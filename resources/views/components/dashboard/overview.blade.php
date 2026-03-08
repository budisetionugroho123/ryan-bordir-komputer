<!-- PAGE: DASHBOARD -->
<div class="page active" id="page-dashboard">

  {{-- Hitung statistik dari data --}}
  @php
    $total        = $produksis->count();
    $selesai      = $produksis->where('status', 'Selesai')->count();
    $terjadwal    = $produksis->where('status', 'Terjadwal')->count();
    $proses       = $produksis->where('status', 'Proses')->count();
    $terlambat    = $produksis->where('status', 'Terlambat')->count();

    // Prediksi benar = error <= 10% dari aktual
    $prediksiBenar = $produksis->filter(function($p) {
      if (!$p->aktual_jam || $p->aktual_jam == 0) return false;
      $errPct = abs($p->prediksi_jam - $p->aktual_jam) / $p->aktual_jam * 100;
      return $errPct <= 10;
    })->count();

    $avgError = $produksis->whereNotNull('aktual_jam')->avg('error');

    // Distribusi jenis kain
    $kainMap   = [1=>'Katun', 2=>'Polyester', 3=>'Drill', 4=>'Taslan', 5=>'Lainnya'];
    $kainCount = $produksis->groupBy('jenis_kain')->map->count();
    $maxKain   = $kainCount->max() ?: 1;

    // R² dari metrics (jika tersedia)
    $r2 = isset($modelMetrics['r2']) ? $modelMetrics['r2'] : '–';

    // Status badge color
    $statusMap = [
      'Selesai'   => 'tag-green',
      'Proses'    => 'tag-brown',
      'Terjadwal' => 'tag-blue',
      'Terlambat' => 'tag-red',
    ];
  @endphp

  <!-- STATS STRIP -->
  <div class="stats-strip">
    <div class="stat-card">
      <div class="stat-icon">🧵</div>
      <div class="stat-label">Total Pesanan</div>
      <div class="stat-value">{{ $total }}</div>
      <div class="stat-sub">
        {{ $terjadwal }} terjadwal · {{ $proses }} proses
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">⏱️</div>
      <div class="stat-label">Akurasi Model</div>
      <div class="stat-value">{{ $r2 }}%</div>
      <div class="stat-sub">R² Score</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">✅</div>
      <div class="stat-label">Prediksi Benar</div>
      <div class="stat-value">{{ $prediksiBenar }}</div>
      <div class="stat-sub">dalam ±10% error</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📉</div>
      <div class="stat-label">Rata-rata Error</div>
      <div class="stat-value">
        {{ $avgError ? number_format($avgError, 1) : '–' }} jam
      </div>
      <div class="stat-sub">MAE rata-rata</div>
    </div>
  </div>

  <div class="two-col section-gap">

    <!-- DISTRIBUSI JENIS KAIN (dinamis dari DB) -->
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Distribusi Pesanan per Jenis Kain</div>
          <div class="card-sub">Berdasarkan data produksi ({{ $total }} pesanan)</div>
        </div>
      </div>
      <div class="bar-chart">
        @foreach($kainMap as $kainId => $kainNama)
          @php
            $count = $kainCount->get($kainId, 0);
            $pct   = $maxKain > 0 ? round($count / $maxKain * 100) : 0;
          @endphp
          <div class="bar-row">
            <div class="bar-row-label">{{ $kainNama }}</div>
            <div class="bar-row-track">
              @if($count > 0)
                <div class="bar-row-fill" style="width:{{ $pct }}%">
                  {{ $count }}
                </div>
              @else
                <div style="padding:6px 10px;font-size:11px;color:var(--text-muted);">
                  0 pesanan
                </div>
              @endif
            </div>
            <div style="font-size:11px;color:var(--text-muted);width:30px;text-align:right;flex-shrink:0;">
              {{ $count }}
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <!-- PESANAN TERBARU -->
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Pesanan Terbaru</div>
          <div class="card-sub">5 data terakhir masuk</div>
        </div>
        <button class="btn btn-sm btn-secondary" onclick="showPage('riwayat', null)">
          Lihat Semua
        </button>
      </div>

      @if($produksis->count() > 0)
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Kode</th>
              <th>Jenis Kain</th>
              <th>Pesanan</th>
              <th>Prediksi</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($produksis->take(5) as $p)
            @php
              $hari     = floor($p->prediksi_jam / 8);
              $sisa     = round(fmod($p->prediksi_jam, 8), 1);
              $durasi   = $hari > 0 ? "{$hari}h {$sisa}j" : "{$sisa}j";
              $tagClass = $statusMap[$p->status] ?? 'tag-blue';
            @endphp
            <tr>
              <td><b>{{ $p->kode_pesanan }}</b></td>
              <td>{{ $kainMap[$p->jenis_kain] ?? 'Lainnya' }}</td>
              <td>{{ $p->jumlah_pesanan }} pcs</td>
              <td>
                <span style="font-weight:700;color:var(--green-mid);">
                  {{ $p->prediksi_jam }} jam
                </span>
                <br>
                <small style="color:var(--text-muted);">({{ $durasi }})</small>
              </td>
              <td>
                <span class="tag {{ $tagClass }}">{{ $p->status }}</span>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @else
      <div style="text-align:center;padding:32px;color:var(--text-muted);font-size:13px;">
        Belum ada data pesanan.<br>
        <button class="btn btn-primary btn-sm" style="margin-top:12px;"
          onclick="showPage('prediksi', null)">
          + Tambah Pesanan Pertama
        </button>
      </div>
      @endif
    </div>
  </div>

  <!-- RINGKASAN STATUS -->
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Ringkasan Status Produksi</div>
        <div class="card-sub">Distribusi status semua pesanan</div>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;">
      @foreach([
        ['Selesai',   $selesai,   'tag-green', '✅'],
        ['Proses',    $proses,    'tag-brown', '⚙️'],
        ['Terjadwal', $terjadwal, 'tag-blue',  '📅'],
        ['Terlambat', $terlambat, 'tag-red',   '⚠️'],
      ] as [$label, $count, $cls, $icon])
      @php $pct = $total > 0 ? round($count / $total * 100) : 0; @endphp
      <div style="background:var(--cream);border-radius:14px;padding:18px;text-align:center;">
        <div style="font-size:24px;margin-bottom:6px;">{{ $icon }}</div>
        <div style="font-size:26px;font-weight:800;color:var(--green-dark);">{{ $count }}</div>
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;margin-top:2px;">
          {{ $label }}
        </div>
        <div style="margin-top:8px;background:#e0e0e0;border-radius:6px;height:6px;overflow:hidden;">
          <div style="height:100%;border-radius:6px;width:{{ $pct }}%;
                      background:var(--green-light);transition:width 1s ease;"></div>
        </div>
        <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">{{ $pct }}%</div>
      </div>
      @endforeach
    </div>
  </div>

</div>