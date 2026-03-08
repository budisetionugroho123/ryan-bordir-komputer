<!-- PAGE: LAPORAN -->
<div class="page" id="page-laporan">
  <div class="two-col section-gap">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Cetak Laporan Produksi</div>
        <div class="card-sub">Export data prediksi dan produksi</div>
      </div>
      <form action="{{ route('laporan.cetak') }}" method="GET" target="_blank">
        <div style="display:flex;flex-direction:column;gap:16px;">
          <div class="form-group">
            <label>Periode</label>
            <select name="periode">
              <option value="bulan_ini">Bulan Ini</option>
              <option value="bulan_lalu">Bulan Lalu</option>
              <option value="semua">Semua Data</option>
            </select>
          </div>
          <div class="form-group">
            <label>Format</label>
            <select name="format">
              <option value="print">Cetak (Browser Print / PDF)</option>
              <option value="xlsx" disabled>Excel (.xlsx) - Coming Soon</option>
            </select>
          </div>
          <div class="form-group">
            <label>Tipe Laporan</label>
            <select name="tipe">
              <option value="lengkap">Laporan Produksi Lengkap</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary">📄 Cetak Laporan</button>
        </div>
      </form>
    </div>
    <div class="card">
      <div class="card-header">
        <div class="card-title">Ringkasan Performa Bulan Ini</div>
      </div>
      <div class="metrics-grid">
        <div class="metric-ring">
          <div class="ring-value">{{ $stats['total'] }}</div>
          <div class="ring-label">Pesanan Masuk</div>
        </div>
        <div class="metric-ring">
          <div class="ring-value">{{ $stats['selesai'] }}</div>
          <div class="ring-label">Selesai</div>
        </div>
        <div class="metric-ring">
          <div class="ring-value">{{ $stats['proses'] }}</div>
          <div class="ring-label">Dalam Proses</div>
        </div>
        <div class="metric-ring">
          <div class="ring-value">
            @php
              $rate = $stats['total'] > 0 ? round(($stats['selesai'] / $stats['total']) * 100, 1) : 0;
            @endphp
            {{ $rate }}%
          </div>
          <div class="ring-label">Completion Rate</div>
        </div>
      </div>
    </div>
  </div>
</div>
