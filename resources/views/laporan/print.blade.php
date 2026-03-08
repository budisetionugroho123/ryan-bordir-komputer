<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Produksi - Ryan Bordir Komputer</title>
    <style>
        body { font-family: 'Arial', sans-serif; color: #333; margin: 0; padding: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #2d6a4f; padding-bottom: 20px; }
        .header h1 { margin: 0; color: #1a3a2a; text-transform: uppercase; font-size: 24px; }
        .header p { margin: 5px 0; font-size: 14px; color: #666; }
        .info { margin-bottom: 20px; display: flex; justify-content: space-between; font-size: 13px; }

        /* Summary boxes */
        .summary { display: flex; gap: 16px; margin-bottom: 24px; }
        .summary-box { flex: 1; border: 1px solid #d4e8dc; border-radius: 8px;
                       padding: 12px 16px; text-align: center; background: #f8fcf9; }
        .summary-box .val { font-size: 22px; font-weight: 800; color: #1a3a2a; }
        .summary-box .lbl { font-size: 11px; color: #5a7a68; margin-top: 2px; text-transform: uppercase; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 11px; }
        th { background-color: #1a3a2a; color: white; font-size: 10px;
             text-transform: uppercase; padding: 8px 6px; border: 1px solid #2d6a4f;
             text-align: center; }
        td { padding: 7px 6px; border: 1px solid #eee; }
        tr:nth-child(even) { background-color: #fafff8; }
        .text-center { text-align: center; }
        .text-right  { text-align: right; }

        /* Status badge */
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px;
                 font-size: 10px; font-weight: 700; }
        .badge-green  { background: #d8f3dc; color: #1a7a3a; }
        .badge-blue   { background: #ddeeff; color: #1a4a7a; }
        .badge-brown  { background: #f5e6dc; color: #6b4226; }
        .badge-red    { background: #fde8e8; color: #c0392b; }

        /* Error pct warna */
        .err-good { color: #2d6a4f; font-weight: 700; }
        .err-warn { color: #e67e22; font-weight: 700; }
        .err-bad  { color: #c0392b; font-weight: 700; }

        .section-title { font-size: 13px; font-weight: 700; color: #1a3a2a;
                         margin: 24px 0 8px; border-left: 4px solid #2d6a4f;
                         padding-left: 10px; }

        .footer { margin-top: 50px; text-align: right; font-size: 13px; }
        .signature { margin-top: 80px; font-weight: bold; border-top: 1px solid #333;
                     display: inline-block; padding-top: 5px; min-width: 200px; }

        @media print {
            body { padding: 20px; font-size: 11px; }
            .no-print { display: none !important; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

@php
    $kainMap     = ['', 'Katun', 'Polyester', 'Drill', 'Taslan', 'Lainnya'];
    $ukuranMap   = ['', 'Kecil', 'Sedang', 'Besar', 'Sangat Besar'];
    $kompleksMap = ['', 'Sederhana', 'Menengah', 'Kompleks'];
    $statusMap   = [
        'Selesai'   => 'badge-green',
        'Terjadwal' => 'badge-blue',
        'Proses'    => 'badge-brown',
        'Terlambat' => 'badge-red',
    ];

    $totalPesanan  = $data->count();
    $sudahAktual   = $data->whereNotNull('aktual_jam')->count();
    $selesai       = $data->where('status', 'Selesai')->count();
    $avgError      = $data->whereNotNull('aktual_jam')->avg('error');
    $avgPrediksi   = $data->avg('prediksi_jam');

    // Hitung akurasi: berapa yang error <= 10%
    $akurat = $data->filter(function($p) {
        if (!$p->aktual_jam || $p->aktual_jam == 0) return false;
        return abs($p->prediksi_jam - $p->aktual_jam) / $p->aktual_jam * 100 <= 10;
    })->count();
@endphp

    <!-- TOMBOL PRINT -->
    <div class="no-print" style="margin-bottom:20px;text-align:right;display:flex;gap:8px;justify-content:flex-end;">
        <button onclick="window.print()"
            style="padding:10px 20px;background:#2d6a4f;color:white;border:none;border-radius:5px;cursor:pointer;font-size:14px;">
            🖨️ Cetak / Simpan PDF
        </button>
        <button onclick="window.close()"
            style="padding:10px 20px;background:#666;color:white;border:none;border-radius:5px;cursor:pointer;font-size:14px;">
            ✕ Tutup
        </button>
    </div>

    <!-- HEADER -->
    <div class="header">
        <h1>Ryan Bordir Komputer</h1>
        <p>Jl. Contoh Alamat No. 123, Kota — Telp: (021) 1234567</p>
        <p><b>LAPORAN DATA PRODUKSI</b></p>
    </div>

    <!-- INFO PERIODE -->
    <div class="info">
        <div>
            Periode: <b>
            @if($periode == 'bulan_ini')   Bulan Ini ({{ now()->translatedFormat('F Y') }})
            @elseif($periode == 'bulan_lalu') Bulan Lalu ({{ now()->subMonth()->translatedFormat('F Y') }})
            @else Semua Data
            @endif
            </b>
        </div>
        <div>Dicetak: <b>{{ now()->format('d/m/Y H:i') }}</b></div>
    </div>

    <!-- SUMMARY BOXES -->
    <div class="summary">
        <div class="summary-box">
            <div class="val">{{ $totalPesanan }}</div>
            <div class="lbl">Total Pesanan</div>
        </div>
        <div class="summary-box">
            <div class="val">{{ $selesai }}</div>
            <div class="lbl">Selesai</div>
        </div>
        <div class="summary-box">
            <div class="val">{{ $sudahAktual }}</div>
            <div class="lbl">Ada Data Aktual</div>
        </div>
        <div class="summary-box">
            <div class="val">{{ $avgError ? number_format($avgError, 1) . ' jam' : '–' }}</div>
            <div class="lbl">Rata-rata Error</div>
        </div>
        <div class="summary-box">
            <div class="val">
                {{ $sudahAktual > 0 ? round($akurat / $sudahAktual * 100, 1) . '%' : '–' }}
            </div>
            <div class="lbl">Akurasi (≤10%)</div>
        </div>
    </div>

    <!-- TABEL UTAMA -->
    <div class="section-title">📋 Detail Data Produksi</div>
    <table>
        <thead>
            <tr>
                <th width="25">No</th>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Kain</th>
                <th>Ukuran</th>
                <th>Kompleksitas</th>
                <th>Stitch</th>
                <th>Qty</th>
                <th>Prediksi (jam)</th>
                <th>Aktual (jam)</th>
                <th>Error</th>
                <th>Error %</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
            @php
                $hasAktual = !is_null($item->aktual_jam) && $item->aktual_jam > 0;
                $errJam    = $hasAktual ? round(abs($item->prediksi_jam - $item->aktual_jam), 2) : null;
                $errPct    = $hasAktual ? round(abs($item->prediksi_jam - $item->aktual_jam) / $item->aktual_jam * 100, 1) : null;
                $errClass  = is_null($errPct) ? '' : ($errPct <= 10 ? 'err-good' : ($errPct <= 25 ? 'err-warn' : 'err-bad'));
                $badgeCls  = $statusMap[$item->status] ?? 'badge-blue';
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><b>{{ $item->kode_pesanan }}</b></td>
                <td>{{ $item->nama_pelanggan ?? '-' }}</td>
                <td>{{ $kainMap[$item->jenis_kain] ?? 'Lainnya' }}</td>
                <td>{{ $ukuranMap[$item->ukuran_desain] ?? '-' }}</td>
                <td>{{ $kompleksMap[$item->kompleksitas] ?? '-' }}</td>
                <td class="text-right">{{ number_format($item->stitch_count) }}</td>
                <td class="text-center">{{ $item->jumlah_pesanan }} pcs</td>
                <td class="text-center"><b>{{ $item->prediksi_jam }}</b></td>
                <td class="text-center">
                    @if($hasAktual)
                        <b>{{ $item->aktual_jam }}</b>
                    @else
                        <span style="color:#bbb;font-size:10px;">Belum diisi</span>
                    @endif
                </td>
                <td class="text-center">
                    @if($hasAktual)
                        <span class="{{ $errClass }}">±{{ $errJam }}</span>
                    @else –
                    @endif
                </td>
                <td class="text-center">
                    @if($hasAktual)
                        <span class="{{ $errClass }}">{{ $errPct }}%</span>
                    @else –
                    @endif
                </td>
                <td class="text-center">
                    <span class="badge {{ $badgeCls }}">{{ $item->status }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="13" class="text-center" style="padding:20px;color:#999;">
                    Tidak ada data untuk periode ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- RINGKASAN EVALUASI (hanya jika ada data aktual) -->
    @if($sudahAktual > 0)
    <div class="section-title" style="margin-top:32px;">📊 Ringkasan Evaluasi Model</div>
    <table style="width:50%;">
        <thead>
            <tr>
                <th>Metrik</th>
                <th>Nilai</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $mae  = $data->whereNotNull('aktual_jam')->avg('error');
                $mape = $data->whereNotNull('aktual_jam')->filter(function($p) {
                    return $p->aktual_jam > 0;
                })->avg(function($p) {
                    return abs($p->prediksi_jam - $p->aktual_jam) / $p->aktual_jam * 100;
                });
            @endphp
            <tr>
                <td>Total Data Aktual</td>
                <td class="text-center"><b>{{ $sudahAktual }}</b></td>
                <td>Data yang sudah selesai produksi</td>
            </tr>
            <tr>
                <td>MAE (Mean Absolute Error)</td>
                <td class="text-center"><b>{{ $mae ? number_format($mae, 2) : '–' }} jam</b></td>
                <td>Rata-rata selisih prediksi vs aktual</td>
            </tr>
            <tr>
                <td>MAPE</td>
                <td class="text-center"><b>{{ $mape ? number_format($mape, 1) : '–' }}%</b></td>
                <td>Rata-rata error dalam persentase</td>
            </tr>
            <tr>
                <td>Prediksi Akurat (≤10% error)</td>
                <td class="text-center">
                    <b>{{ $akurat }} / {{ $sudahAktual }}</b>
                </td>
                <td>{{ $sudahAktual > 0 ? round($akurat/$sudahAktual*100,1) : 0 }}% dari data yang ada aktual</td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- FOOTER -->
    <div class="footer">
        <p>Divalidasi pada: {{ now()->format('d F Y') }}</p>
        <br>
        <p>Hormat Kami,</p>
        <div class="signature">Manager Produksi</div>
    </div>

</body>
</html>