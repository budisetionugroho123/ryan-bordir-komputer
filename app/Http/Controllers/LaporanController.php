<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        // For stats in the ring metrics
        $stats = [
            'total' => Produksi::count(),
            'selesai' => Produksi::where('status', 'Selesai')->count(),
            'proses' => Produksi::where('status', 'Proses')->count(),
            'terjadwal' => Produksi::where('status', 'Terjadwal')->count(),
        ];
        
        return $stats;
    }

    public function cetak(Request $request)
    {
        $periode = $request->query('periode', 'bulan_ini');
        $query   = Produksi::query();

        if ($periode == 'bulan_ini') {
            $query->whereMonth('created_at', now()->month)
                  ->whereYear('created_at', now()->year);
        } elseif ($periode == 'bulan_lalu') {
            $query->whereMonth('created_at', now()->subMonth()->month)
                  ->whereYear('created_at', now()->subMonth()->year);
        }
        // 'semua' = tidak ada filter

        $data = $query->orderBy('created_at', 'desc')->get();

        return view('laporan.print', compact('data', 'periode'));
    }

}
