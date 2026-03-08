@extends('layouts.app')

@section('content')

@include('components.dashboard.overview')
@include('components.dashboard.prediksi')
@include('components.dashboard.riwayat')
@include('components.dashboard.alur')

@if(Auth::check() && Auth::user()->role === 'admin')
@include('components.dashboard.evaluasi')
@include('components.dashboard.laporan')
@include('components.dashboard.admin.operator')
@endif

@endsection

@push('scripts')
<script>
  // MAP DB DATA TO VUE
  const sampleData = [
    @php
      $kains = ['', 'Katun', 'Polyester', 'Drill', 'Taslan', 'Lainnya'];
      $ukurans = ['', 'Kecil', 'Sedang', 'Besar', 'Sangat Besar'];
      $kompleks = ['', 'Sederhana', 'Menengah', 'Kompleks'];
    @endphp
    @foreach($produksis as $p)
    ['{{ $p->kode_pesanan }}', '{{ $kains[$p->jenis_kain] ?? "Lainnya" }}', '{{ $ukurans[$p->ukuran_desain] ?? "Sedang" }}', {{ $p->jumlah_warna }}, {{ $p->stitch_count }}, {{ $p->jumlah_pesanan }}, '{{ $kompleks[$p->kompleksitas] ?? "Sederhana" }}', {{ $p->aktual_jam ?? $p->prediksi_jam }}, {{ $p->prediksi_jam }}, {{ $p->error ?? 0 }}],
    @endforeach
  ];

  function loadRiwayat() {
    const tbody = document.getElementById('riwayat-body');
    if(!tbody) return;
    tbody.innerHTML = sampleData.map(d => {
      const errPct = d[7] > 0 ? ((d[9] / d[7]) * 100).toFixed(1) : 0;
      const statusClass = errPct <= 5 ? 'tag-green' : errPct <= 10 ? 'tag-brown' : 'tag-blue';
      return `<tr>
    <td><b>${d[0]}</b></td><td>${d[1]}</td><td>${d[2]}</td><td>${d[3]}</td>
    <td>${d[4]}</td><td>${d[5]} pcs</td><td>${d[6]}</td>
    <td><b>${d[7]}</b></td><td>${d[8]}</td>
    <td><span class="tag ${statusClass}">±${d[9]} jam</span></td>
    <td><span class="tag tag-green">Selesai</span></td>
  </tr>`;
    }).join('');
  }
  loadRiwayat();

  function loadEval() {
    const evalData = sampleData.map(d => [d[7], d[8]]);
    const tbody = document.getElementById('eval-body');
    if(!tbody) return;
    tbody.innerHTML = evalData.map((d, i) => {
      const diff = Math.abs(d[0] - d[1]).toFixed(1);
      const pct = d[0] > 0 ? ((diff / d[0]) * 100).toFixed(1) : 0;
      const cls = pct <= 5 ? 'tag-green' : pct <= 10 ? 'tag-brown' : 'tag-blue';
      return `<tr>
    <td>${i + 1}</td><td>${d[0]}</td><td>${d[1]}</td>
    <td>±${diff}</td><td>${pct}%</td>
    <td><span class="tag ${cls}">${pct <= 5 ? 'Baik' : pct <= 10 ? 'Cukup' : 'Kurang'}</span></td>
  </tr>`;
    }).join('');
  }
  loadEval();

  async function prediksi() {
    const kain     = document.getElementById('jenis_kain').value;
    const ukuran   = document.getElementById('ukuran').value;
    const warna    = document.getElementById('jumlah_warna').value;
    const stitch   = document.getElementById('stitch').value;
    const pesanan  = document.getElementById('jumlah_pesanan').value;
    const kompleks = document.getElementById('kompleksitas').value;
    const kode     = document.getElementById('kode').value.trim();
    const nama     = document.getElementById('nama').value.trim();

    if (!kode || !kain || !ukuran || !warna || !stitch || !pesanan || !kompleks) {
        Swal.fire({
            icon: 'warning',
            title: 'Field belum lengkap',
            text: 'Harap lengkapi semua field sebelum menjalankan prediksi.',
            confirmButtonColor: '#2d6a4f',
            confirmButtonText: 'Oke, mengerti'
        });
        return;
    }

    // Loading state
    const btn = document.querySelector('[onclick="prediksi()"]');
    btn.disabled = true;
    btn.innerHTML = '⏳ Memproses...';

    try {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const res = await fetch('/predict', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                kode_pesanan:   kode,
                nama_pelanggan: nama,
                jenis_kain:     parseInt(kain),
                ukuran_desain:  parseInt(ukuran),
                jumlah_warna:   parseInt(warna),
                stitch_count:   parseFloat(stitch),
                jumlah_pesanan: parseInt(pesanan),
                kompleksitas:   parseInt(kompleks),
            })
        });

        const result = await res.json();

        if (result.success) {
            const ml    = result.ml;
            const hasil = ml.prediksi_jam;
            const low   = ml.interval_bawah ?? parseFloat((hasil * 0.92).toFixed(1));
            const high  = ml.interval_atas  ?? parseFloat((hasil * 1.08).toFixed(1));
            const conf  = ml.confidence     ?? 90;

            // Konversi jam ke hari (1 hari = 8 jam kerja)
            const JAM_KERJA = 8;
            const hariPenuh  = Math.floor(hasil / JAM_KERJA);
            const sisaJam    = (hasil % JAM_KERJA).toFixed(1);
            const hariLow    = Math.floor(low / JAM_KERJA);
            const hariHigh   = Math.ceil(high / JAM_KERJA);

            // Format tampilan durasi
            let durasiTeks = '';
            if (hariPenuh === 0) {
                durasiTeks = `${sisaJam} jam`;
            } else if (sisaJam == 0) {
                durasiTeks = `${hariPenuh} hari`;
            } else {
                durasiTeks = `${hariPenuh} hari ${sisaJam} jam`;
            }

            // Tampilkan hasil
            document.getElementById('result-placeholder').style.display = 'none';
            const box = document.getElementById('result-box');
            box.classList.add('show');

            // Tampilkan jam + konversi hari
            document.getElementById('result-value').textContent = hasil;
            document.getElementById('result-range').textContent =
                `Rentang: ${low} – ${high} jam  (${hariLow}–${hariHigh} hari kerja)`;
            document.getElementById('conf-pct').textContent = conf + '%';
            setTimeout(() => {
                document.getElementById('conf-fill').style.width = conf + '%';
            }, 100);

            // Tambah info hari di bawah result-box
            const existingInfo = document.getElementById('durasi-info');
            if (existingInfo) existingInfo.remove();

            const infoEl = document.createElement('div');
            infoEl.id = 'durasi-info';
            infoEl.style.cssText = `
                margin-top: 12px;
                background: rgba(255,255,255,0.15);
                border-radius: 10px;
                padding: 12px 16px;
                font-size: 13px;
                text-align: center;
                color: white;
            `;
            infoEl.innerHTML = `
                📅 Estimasi selesai: <b>${durasiTeks}</b>
                <br><small style="opacity:0.7">Asumsi 8 jam kerja/hari</small>
            `;
            box.appendChild(infoEl);
        // ─── FEATURE IMPORTANCE ───
            const labelMap = {
                stitch_count:   'Stitch Count',
                jumlah_pesanan: 'Jml Pesanan',
                kompleksitas:   'Kompleksitas',
                jumlah_warna:   'Jml Warna',
                ukuran_desain:  'Ukuran Desain',
                jenis_kain:     'Jenis Kain',
            };

            const importance = ml.feature_importance;

            if (importance && Object.keys(importance).length > 0) {
                const sorted = Object.entries(importance).sort((a, b) => b[1] - a[1]);
                document.getElementById('feature-importance').innerHTML = sorted.map(([key, val]) => {
                    const pct = Math.round(val * 100);
                    return `<div class="bar-row">
                        <div class="bar-row-label" style="font-size:11px;">${labelMap[key] ?? key}</div>
                        <div class="bar-row-track">
                            <div class="bar-row-fill" style="width:${pct}%">${pct}%</div>
                        </div>
                    </div>`;
                }).join('');
            } else {
                document.getElementById('feature-importance').innerHTML =
                    '<div style="text-align:center;color:var(--text-muted);font-size:13px;padding:16px;">⚠️ Data tidak tersedia dari API</div>';
            }
            // Swal success
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Prediksi Berhasil! 🎉',
                    html: `Estimasi: <b>${hasil} jam</b> &nbsp;|&nbsp; <b>${durasiTeks}</b><br>
                          <small style="color:#888">Data berhasil disimpan ke database</small>`,
                    confirmButtonColor: '#2d6a4f',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true,
                });
                // Reload tabel riwayat di background
                if (typeof $ !== 'undefined' && $.fn.DataTable.isDataTable('#table-riwayat')) {
                    $('#table-riwayat').DataTable().ajax.reload(null, false);
                }
            }, 500);
        }
        else {
            // Tampilkan error validasi dari Laravel
            const errors = result.errors
                ? Object.values(result.errors).flat().join('\n')
                : result.message ?? 'Periksa kembali data Anda.';

            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan',
                text: errors,
                confirmButtonColor: '#2d6a4f',
            });
        }

    } catch (e) {
        console.error(e);
        Swal.fire({
            icon: 'error',
            title: 'Koneksi Bermasalah',
            text: 'Gagal terhubung ke server. Pastikan Flask API berjalan di port 5000.',
            confirmButtonColor: '#2d6a4f',
        });
    } finally {
        btn.disabled = false;
        btn.innerHTML = '🤖 Prediksi Durasi';
    }
}

  function resetForm() {
    ['kode', 'nama', 'jumlah_warna', 'stitch', 'jumlah_pesanan'].forEach(id => { document.getElementById(id).value = ''; });
    ['jenis_kain', 'ukuran', 'kompleksitas'].forEach(id => { document.getElementById(id).value = ''; });
    document.getElementById('result-box').classList.remove('show');
    document.getElementById('result-placeholder').style.display = '';
    document.getElementById('feature-importance').innerHTML = '<div style="text-align:center;color:var(--text-muted);font-size:13px;padding:16px;">Akan muncul setelah prediksi</div>';
    document.getElementById('conf-fill').style.width = '0%';
  }
</script>
@endpush
