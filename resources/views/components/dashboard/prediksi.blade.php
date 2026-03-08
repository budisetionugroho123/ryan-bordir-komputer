<!-- PAGE: PREDIKSI -->
<div class="page" id="page-prediksi">
  <div class="alert alert-info">
    💡 Masukkan data produksi bordir di bawah ini. Sistem akan menggunakan model Random Forest untuk memprediksi
    durasi produksi secara otomatis.
  </div>

  <div class="two-col">
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Input Data Produksi</div>
          <div class="card-sub">Semua field wajib diisi</div>
        </div>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label>Kode Pesanan</label>
          <input type="text" id="kode" placeholder="Contoh: #B246" />
        </div>
        <div class="form-group">
          <label>Nama Pelanggan</label>
          <input type="text" id="nama" placeholder="Nama pelanggan" />
        </div>
        <div class="form-group">
          <label>Jenis Kain</label>
          <select id="jenis_kain">
            <option value="">-- Pilih --</option>
            <option value="1">Katun</option>
            <option value="2">Polyester</option>
            <option value="3">Drill</option>
            <option value="4">Taslan</option>
            <option value="5">Lainnya</option>
          </select>
        </div>
        <div class="form-group">
          <label>Ukuran Desain</label>
          <select id="ukuran">
            <option value="">-- Pilih --</option>
            <option value="1">Kecil (≤5cm)</option>
            <option value="2">Sedang (5–10cm)</option>
            <option value="3">Besar (10–20cm)</option>
            <option value="4">Sangat Besar (>20cm)</option>
          </select>
        </div>
        <div class="form-group">
          <label>Jumlah Warna</label>
          <input type="number" id="jumlah_warna" min="1" max="20" placeholder="Contoh: 4" />
          <span class="hint">Rentang 1–20 warna</span>
        </div>
        <div class="form-group">
          <label>Stitch Count (×1000)</label>
          <input type="number" id="stitch" min="1" placeholder="Contoh: 12" />
          <span class="hint">Jumlah tusukan dalam ribuan</span>
        </div>
        <div class="form-group">
          <label>Jumlah Pesanan (pcs)</label>
          <input type="number" id="jumlah_pesanan" min="1" placeholder="Contoh: 50" />
        </div>
        <div class="form-group">
          <label>Kompleksitas Desain</label>
          <select id="kompleksitas">
            <option value="">-- Pilih --</option>
            <option value="1">Sederhana</option>
            <option value="2">Menengah</option>
            <option value="3">Kompleks</option>
          </select>
        </div>
      </div>

      <div style="display:flex;gap:12px;margin-top:24px;">
        <button class="btn btn-primary" onclick="prediksi()">🤖 Prediksi Durasi</button>
        <button class="btn btn-secondary" onclick="resetForm()">↺ Reset</button>
      </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:20px;">
      <div class="card">
        <div class="card-header">
          <div>
            <div class="card-title">Hasil Prediksi</div>
            <div class="card-sub">Output Random Forest</div>
          </div>
        </div>
        <div class="result-box" id="result-box">
          <div class="result-label">Estimasi Durasi Produksi</div>
          <div class="result-value" id="result-value">–</div>
          <div class="result-unit">Jam</div>
          <div class="result-range" id="result-range">Rentang: – jam</div>
          <div class="confidence-bar">
            <div class="conf-label"><span>Kepercayaan Model</span><span id="conf-pct">–</span></div>
            <div class="bar-track">
              <div class="bar-fill" id="conf-fill" style="width:0%"></div>
            </div>
          </div>
        </div>
        <div id="result-placeholder"
          style="text-align:center;padding:40px 0;color:var(--text-muted);font-size:13px;">
          ← Isi form dan klik "Prediksi Durasi"<br>untuk melihat hasil estimasi
        </div>
      </div>

      <div class="card">
        <div class="card-title" style="margin-bottom:16px;">Faktor Penentu Utama</div>
        <div class="bar-chart" id="feature-importance">
          <div style="text-align:center;color:var(--text-muted);font-size:13px;padding:16px;">Akan muncul setelah prediksi</div>
        </div>
      </div>
    </div>
  </div>
</div>
