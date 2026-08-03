<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produksi;
use App\Services\PythonMLService;

class ProduksiController extends Controller
{
    protected PythonMLService $ml;

    public function __construct(PythonMLService $ml)
    {
        $this->ml = $ml;
    }

    public function index()
    {
        $produksis = Produksi::orderBy('created_at', 'desc')->get();

        $stats = [
            'total'       => Produksi::count(),
            'selesai'     => Produksi::where('status', 'Selesai')->count(),
            'proses'      => Produksi::where('status', 'Proses')->count(),
            'tepat_waktu' => Produksi::where('status', 'Selesai')->count(),
            'terlambat'   => Produksi::where('status', 'Terlambat')->count(),
        ];

        $modelMetrics = $this->ml->getMetrics();

        return view('dashboard', compact('produksis', 'stats', 'modelMetrics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_pesanan'   => 'required|unique:produksis',
            'nama_pelanggan' => 'nullable|string',
            'jenis_kain'     => 'required|integer|between:1,5',
            'ukuran_desain'  => 'required|integer|between:1,4',
            'jumlah_warna'   => 'required|integer|min:1|max:20',
            'stitch_count'   => 'required|numeric|min:1',
            'jumlah_pesanan' => 'required|integer|min:1',
            'kompleksitas'   => 'required|integer|between:1,3',
        ]);

        $result = $this->ml->predict($request->all());

        $produksi = Produksi::create([
            'kode_pesanan'   => $request->kode_pesanan,
            'nama_pelanggan' => $request->nama_pelanggan,
            'jenis_kain'     => $request->jenis_kain,
            'ukuran_desain'  => $request->ukuran_desain,
            'jumlah_warna'   => $request->jumlah_warna,
            'stitch_count'   => $request->stitch_count,
            'jumlah_pesanan' => $request->jumlah_pesanan,
            'kompleksitas'   => $request->kompleksitas,
            'prediksi_jam'   => $result['prediksi_jam'],
            'interval_bawah' => $result['interval_bawah'] ?? null,
            'interval_atas'  => $result['interval_atas'] ?? null,
            'confidence'     => $result['confidence'] ?? null,
            'status'         => 'Terjadwal',
        ]);

        return response()->json([
            'success' => true,
            'data'    => $produksi,
            'ml'      => $result,
        ]);
    }

    // ─── UPDATE AKTUAL JAM ───
    public function updateAktual(Request $request, $id)
    {
        $request->validate([
            'aktual_jam' => 'required|numeric|min:0.1|max:9999',
        ]);

        $produksi = Produksi::findOrFail($id);
        $aktual   = $request->aktual_jam;
        $prediksi = $produksi->prediksi_jam;

        $produksi->aktual_jam = $aktual;
        $produksi->error      = round(abs($prediksi - $aktual), 2);
        $produksi->status     = 'Selesai';
        $produksi->save();

        $errorPct = $prediksi > 0 ? round(abs($prediksi - $aktual) / $aktual * 100, 1) : 0;

        return response()->json([
            'success'   => true,
            'message'   => 'Aktual jam berhasil disimpan.',
            'error_jam' => $produksi->error,
            'error_pct' => $errorPct,
        ]);
    }

    // ─── UPDATE STATUS SAJA ───
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Terjadwal,Proses,Selesai,Terlambat',
        ]);

        $produksi = Produksi::findOrFail($id);
        $produksi->status = $request->status;
        $produksi->save();

        return response()->json(['success' => true]);
    }

    public function dataRiwayat(Request $request)
    {
        if ($request->ajax()) {
            $data = Produksi::select('*')->orderBy('created_at', 'desc');

            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('jenis_kain_label', function ($row) {
                    $map = ['', 'Katun', 'Polyester', 'Drill', 'Taslan', 'Lainnya'];
                    return $map[$row->jenis_kain] ?? 'Lainnya';
                })
                ->addColumn('ukuran_label', function ($row) {
                    $map = ['', 'Kecil', 'Sedang', 'Besar', 'Sangat Besar'];
                    return $map[$row->ukuran_desain] ?? 'Sedang';
                })
                ->addColumn('kompleksitas_label', function ($row) {
                    $map = ['', 'Sederhana', 'Menengah', 'Kompleks'];
                    return $map[$row->kompleksitas] ?? 'Sederhana';
                })
                ->addColumn('aktual_display', function ($row) {
                    if ($row->aktual_jam) {
                        $hari = floor($row->aktual_jam / 8);
                        $sisa = round(fmod($row->aktual_jam, 8), 1);
                        $teks = $hari > 0 ? "{$hari}h {$sisa}j" : "{$sisa}j";
                        return '<b>' . $row->aktual_jam . ' jam</b><br>
                                <small style="color:#5a7a68">(' . $teks . ')</small>';
                    }
                    return '<span style="color:#ccc;font-size:12px;">Belum diisi</span>';
                })
                ->addColumn('error_val', function ($row) {
                    if ($row->aktual_jam && $row->prediksi_jam) {
                        $err    = round(abs($row->aktual_jam - $row->prediksi_jam), 2);
                        $errPct = round(abs($row->aktual_jam - $row->prediksi_jam) / $row->aktual_jam * 100, 1);
                        return '±' . $err . ' jam<br><small>(' . $errPct . '%)</small>';
                    }
                    return '<span style="color:#ccc">-</span>';
                })
                ->addColumn('status_badge', function ($row) {
                    $map = [
                        'Selesai'   => 'tag-green',
                        'Proses'    => 'tag-brown',
                        'Terjadwal' => 'tag-blue',
                        'Terlambat' => 'tag-red',
                    ];
                    $class = $map[$row->status] ?? 'tag-blue';
                    return '<span class="tag ' . $class . '">' . $row->status . '</span>';
                })
                ->addColumn('penilaian', fn ($row) => $this->penilaianTag($row))
                ->addColumn('action', function ($row) {
                    $aktual = $row->aktual_jam ?? 'null';
                    return '
                        <button onclick="editAktual(' . $row->id . ', ' . $aktual . ')"
                            class="btn btn-sm btn-secondary"
                            style="font-size:11px;padding:5px 10px;">
                            ✏️ Aktual
                        </button>
                    ';
                })
                ->rawColumns(['status_badge', 'aktual_display', 'error_val', 'penilaian', 'action'])
                ->make(true);
        }
    }

    public function dataEvaluasi(Request $request)
    {
        if ($request->ajax()) {
            $data = Produksi::select('*')
                ->whereNotNull('aktual_jam')
                ->orderBy('created_at', 'desc');

            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('aktual_jam', function ($row) {
                    return $row->aktual_jam;
                })
                ->addColumn('selisih', function ($row) {
                    return round(abs($row->aktual_jam - $row->prediksi_jam), 1);
                })
                ->addColumn('error_pct', function ($row) {
                    if ($row->aktual_jam > 0) {
                        return round(abs($row->aktual_jam - $row->prediksi_jam) / $row->aktual_jam * 100, 1);
                    }
                    return 0;
                })
                ->addColumn('penilaian', fn ($row) => $this->penilaianTag($row))
                ->rawColumns(['penilaian'])
                ->make(true);
        }
    }

    // Penilaian akurasi prediksi: error <=5% Baik, <=10% Cukup, sisanya Kurang
    private function penilaianTag($row): string
    {
        if (!$row->aktual_jam || !$row->prediksi_jam) {
            return '<span style="color:#ccc">-</span>';
        }

        $pct = abs($row->aktual_jam - $row->prediksi_jam) / $row->aktual_jam * 100;

        if ($pct <= 5)      return '<span class="tag tag-green">Baik</span>';
        elseif ($pct <= 10) return '<span class="tag tag-brown">Cukup</span>';
        else                return '<span class="tag" style="background:#fde8e8;color:#c0392b;">Kurang</span>';
    }

    public function getModelMetrics()
    {
        return response()->json($this->ml->getMetrics());
    }

    public function retrainModel()
    {
        return response()->json($this->ml->retrain());
    }

    public function uploadCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',  // hapus mimes, cek manual
            'mode' => 'required|in:append,replace',
        ]);

        try {
            $file = $request->file('file');

            // Cek ekstensi manual
            if (strtolower($file->getClientOriginalExtension()) !== 'csv') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya file .csv yang diterima.'
                ], 422);
            }

            $mode    = $request->mode;
            $content = file_get_contents($file->getRealPath());

            // Kirim ke Python API
            $response = \Illuminate\Support\Facades\Http::timeout(30)
                ->attach('file', $content, 'data.csv', ['Content-Type' => 'text/csv'])
                ->post(config('ml.python_api_url') . '/upload-csv', [
                    'mode' => $mode,
                ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json([
                'success' => false,
                'message' => 'Python API error: ' . $response->body()
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}