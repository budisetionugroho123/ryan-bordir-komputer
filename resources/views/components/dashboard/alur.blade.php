<!-- PAGE: ALUR SISTEM -->
<div class="page" id="page-alur">
  <div class="two-col section-gap">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Alur Sistem Berjalan (Manual)</div>
        <div class="card-sub">Proses sebelum implementasi sistem</div>
      </div>
      <div class="flow-wrap">
        <div class="flow-node oval">Mulai</div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Pelanggan melakukan pemesanan</div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Operator mencatat data pesanan<br><small style="font-weight:400">(jenis kain,
            ukuran, warna, jumlah)</small></div>
        <div class="flow-arrow"></div>
        <div class="flow-node diamond">Operator memperkirakan durasi<br><small style="font-weight:400">secara
            manual (pengalaman)</small></div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Penjadwalan produksi</div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Proses produksi bordir<br><small style="font-weight:400">(mesin bordir
            komputer)</small></div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Produksi selesai</div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Produk diserahkan ke pelanggan</div>
        <div class="flow-arrow"></div>
        <div class="flow-node oval">Selesai</div>
      </div>
      <div style="margin-top:24px;">
        <div class="card-title" style="font-size:14px;margin-bottom:12px;">⚠️ Kelemahan Sistem Berjalan</div>
        <div style="display:flex;flex-direction:column;gap:8px;">
          <div
            style="padding:10px 14px;background:#fff3cd;border-radius:10px;font-size:13px;border-left:4px solid #f0c040;">
            a. Estimasi durasi produksi sering tidak akurat</div>
          <div
            style="padding:10px 14px;background:#fff3cd;border-radius:10px;font-size:13px;border-left:4px solid #f0c040;">
            b. Terjadi penumpukan pekerjaan akibat kesalahan perencanaan waktu</div>
          <div
            style="padding:10px 14px;background:#fff3cd;border-radius:10px;font-size:13px;border-left:4px solid #f0c040;">
            c. Ketergantungan pada subjektivitas operator</div>
          <div
            style="padding:10px 14px;background:#fff3cd;border-radius:10px;font-size:13px;border-left:4px solid #f0c040;">
            d. Data historis produksi belum dimanfaatkan secara optimal</div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div class="card-title">Alur Sistem Usulan (Random Forest)</div>
        <div class="card-sub">Proses setelah implementasi sistem</div>
      </div>
      <div class="flow-wrap">
        <div class="flow-node oval">Mulai</div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Pelanggan melakukan pemesanan</div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Admin / Operator login ke sistem</div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Input data produksi<br><small style="font-weight:400">(jenis kain, ukuran, warna,
            stitch, pesanan)</small></div>
        <div class="flow-arrow"></div>
        <div class="flow-node diamond">Validasi data input</div>
        <div class="flow-arrow"></div>
        <div class="flow-node" style="background:var(--green-soft);border-color:var(--green-mid);">Proses prediksi
          durasi<br><small style="font-weight:400">menggunakan Random Forest</small></div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Menampilkan hasil prediksi<br><small style="font-weight:400">durasi
            produksi</small></div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Simpan data produksi & hasil prediksi</div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Penjadwalan dan proses produksi bordir</div>
        <div class="flow-arrow"></div>
        <div class="flow-node">Produksi selesai & pembuatan laporan</div>
        <div class="flow-arrow"></div>
        <div class="flow-node oval">Selesai</div>
      </div>
      <div style="margin-top:24px;">
        <div class="card-title" style="font-size:14px;margin-bottom:12px;">✅ Keunggulan Sistem Usulan</div>
        <div style="display:flex;flex-direction:column;gap:8px;">
          <div
            style="padding:10px 14px;background:var(--green-pale);border-radius:10px;font-size:13px;border-left:4px solid var(--green-light);">
            a. Prediksi berbasis data historis yang akurat (R² 91.3%)</div>
          <div
            style="padding:10px 14px;background:var(--green-pale);border-radius:10px;font-size:13px;border-left:4px solid var(--green-light);">
            b. Mengurangi subjektivitas dan kesalahan estimasi operator</div>
          <div
            style="padding:10px 14px;background:var(--green-pale);border-radius:10px;font-size:13px;border-left:4px solid var(--green-light);">
            c. Penjadwalan produksi lebih optimal dan terencana</div>
          <div
            style="padding:10px 14px;background:var(--green-pale);border-radius:10px;font-size:13px;border-left:4px solid var(--green-light);">
            d. Data historis dimanfaatkan untuk meningkatkan akurasi model</div>
        </div>
      </div>
    </div>
  </div>
</div>
