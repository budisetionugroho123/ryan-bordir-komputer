<!-- EVALUASI -->
<div class="page" id="page-model">

  <!-- ── METRICS STRIP ── -->
  <div class="stats-strip" style="margin-bottom:24px;" id="metrics-strip">
    <div class="stat-card">
      <div class="stat-icon">🎯</div>
      <div class="stat-label">R² Score</div>
      <div class="stat-value" id="metric-r2">–</div>
      <div class="stat-sub">Akurasi model</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📏</div>
      <div class="stat-label">MAE</div>
      <div class="stat-value" id="metric-mae">–</div>
      <div class="stat-sub">jam (rata-rata error)</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📐</div>
      <div class="stat-label">RMSE</div>
      <div class="stat-value" id="metric-rmse">–</div>
      <div class="stat-sub">jam (root mean square)</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📉</div>
      <div class="stat-label">MAPE</div>
      <div class="stat-value" id="metric-mape">–</div>
      <div class="stat-sub">% (error persentase)</div>
    </div>
  </div>

  <div class="two-col" style="margin-bottom:24px;">

    <!-- ── RETRAIN ── -->
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">🔄 Latih Ulang Model</div>
          <div class="card-sub">Gunakan data terbaru untuk meningkatkan akurasi</div>
        </div>
        <span class="badge-status" id="model-status-badge">🟢 Model Aktif</span>
      </div>
      <div style="display:flex;flex-direction:column;gap:14px;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div style="background:var(--green-pale);border-radius:12px;padding:14px;text-align:center;">
            <div style="font-size:22px;font-weight:800;color:var(--green-dark);" id="info-n-train">–</div>
            <div style="font-size:11px;color:var(--text-muted);font-weight:600;margin-top:2px;">Data Training</div>
          </div>
          <div style="background:var(--green-pale);border-radius:12px;padding:14px;text-align:center;">
            <div style="font-size:22px;font-weight:800;color:var(--green-dark);" id="info-n-test">–</div>
            <div style="font-size:11px;color:var(--text-muted);font-weight:600;margin-top:2px;">Data Testing</div>
          </div>
        </div>
        <div class="alert alert-info" style="margin-bottom:0;">
          💡 Retrain otomatis menggunakan semua data produksi yang sudah memiliki <b>aktual jam</b>.
          Semakin banyak data aktual, semakin akurat model.
        </div>
        <div id="retrain-log" style="display:none;
            background:#1a3a2a;color:#b7e4c7;border-radius:12px;
            padding:14px;font-size:12px;font-family:monospace;
            max-height:120px;overflow-y:auto;line-height:1.8;">
        </div>
        <button class="btn btn-primary" id="btn-retrain" onclick="doRetrain()">
          🔄 Latih Ulang Sekarang
        </button>
      </div>
    </div>

    <!-- ── FEATURE IMPORTANCE ── -->
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">📊 Feature Importance</div>
          <div class="card-sub">Kontribusi setiap fitur terhadap prediksi</div>
        </div>
      </div>
      <div class="bar-chart" id="feature-importance-model">
        <div style="text-align:center;color:var(--text-muted);font-size:13px;padding:20px;">
          Memuat data...
        </div>
      </div>
    </div>
  </div>

  <!-- ── UPLOAD CSV ── -->
  <div class="card" style="margin-bottom:24px;">
    <div class="card-header">
      <div>
        <div class="card-title">📤 Upload Data Training</div>
        <div class="card-sub">Upload file CSV untuk menambah atau mengganti data latih model</div>
      </div>
      <button onclick="downloadTemplate()" class="btn btn-sm btn-secondary">⬇️ Download Template CSV</button>
    </div>

    <!-- Drop Zone -->
    <div id="drop-zone" onclick="document.getElementById('csv-input').click()"
      style="border:2px dashed #b7e4c7;border-radius:14px;padding:36px;
             text-align:center;cursor:pointer;transition:all 0.2s;
             background:var(--cream);margin-bottom:16px;">
      <div style="font-size:36px;margin-bottom:8px;">📂</div>
      <div style="font-weight:600;color:var(--green-dark);font-size:14px;">
        Klik atau drag & drop file CSV di sini
      </div>
      <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">
        Format: .csv | Maks: 10MB
      </div>
      <input type="file" id="csv-input" accept=".csv" style="display:none" onchange="handleFileSelect(this.files[0])" />
    </div>

    <!-- Preview file terpilih -->
    <div id="file-preview" style="display:none;margin-bottom:16px;">
      <div style="background:var(--green-pale);border-radius:12px;padding:16px;
                  display:flex;align-items:center;justify-content:space-between;">
        <div style="display:flex;align-items:center;gap:12px;">
          <span style="font-size:24px;">📄</span>
          <div>
            <div style="font-weight:700;color:var(--green-dark);font-size:14px;" id="file-name">–</div>
            <div style="font-size:12px;color:var(--text-muted);" id="file-info">–</div>
          </div>
        </div>
        <button onclick="clearFile()" style="background:none;border:none;cursor:pointer;
                font-size:18px;color:var(--text-muted);">✕</button>
      </div>
    </div>

    <!-- Preview tabel CSV -->
    <div id="csv-table-preview" style="display:none;margin-bottom:16px;">
      <div style="font-size:13px;font-weight:600;color:var(--green-dark);margin-bottom:8px;">
        👁️ Preview Data (5 baris pertama):
      </div>
      <div style="overflow-x:auto;border-radius:10px;border:1px solid var(--green-soft);">
        <table style="width:100%;border-collapse:collapse;font-size:12px;" id="preview-table">
        </table>
      </div>
    </div>

    <!-- Validasi info -->
    <div id="csv-validation" style="display:none;margin-bottom:16px;"></div>

    <!-- Mode upload -->
    <div style="display:flex;gap:16px;margin-bottom:16px;">
      <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;">
        <input type="radio" name="upload-mode" value="append" checked
          style="accent-color:var(--green-mid);width:16px;height:16px;" />
        <div>
          <b>Tambahkan</b> ke data yang sudah ada
          <div style="font-size:11px;color:var(--text-muted);">Data lama tetap tersimpan</div>
        </div>
      </label>
      <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;">
        <input type="radio" name="upload-mode" value="replace"
          style="accent-color:#c0392b;width:16px;height:16px;" />
        <div>
          <b style="color:#c0392b;">Ganti</b> semua data training
          <div style="font-size:11px;color:#c0392b;">⚠️ Data lama akan dihapus</div>
        </div>
      </label>
    </div>

    <button class="btn btn-primary" id="btn-upload" onclick="uploadCSV()" disabled>
      📤 Upload & Proses Data
    </button>
  </div>

  <!-- ── TABEL PERBANDINGAN ── -->
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Perbandingan Prediksi vs Aktual</div>
        <div class="card-sub">Hanya menampilkan data yang sudah diisi aktual jam</div>
      </div>
      <span id="eval-count" style="font-size:12px;color:var(--text-muted);">– data</span>
    </div>
    <div class="table-wrap">
      <table id="table-evaluasi" width="100%">
        <thead>
          <tr>
            <th>#</th>
            <th>Kode Pesanan</th>
            <th>Aktual (jam)</th>
            <th>Prediksi (jam)</th>
            <th>Selisih</th>
            <th>Error (%)</th>
            <th>Penilaian</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>

</div>

@push('scripts')
<script>
// ── LOAD METRICS ──
function loadModelMetrics() {
    fetch('/model/metrics', { headers: { 'Accept': 'application/json' } })
    .then(r => r.json())
    .then(data => {
        if (data.error) {
            document.getElementById('model-status-badge').textContent = '🔴 API Offline';
            document.getElementById('model-status-badge').style.background = '#fde8e8';
            document.getElementById('model-status-badge').style.color = '#c0392b';
            return;
        }
        document.getElementById('metric-r2').textContent    = (data.r2   ?? '–') + '%';
        document.getElementById('metric-mae').textContent   = data.mae   ?? '–';
        document.getElementById('metric-rmse').textContent  = data.rmse  ?? '–';
        document.getElementById('metric-mape').textContent  = (data.mape ?? '–') + '%';
        document.getElementById('info-n-train').textContent = data.n_train ?? '–';
        document.getElementById('info-n-test').textContent  = data.n_test  ?? '–';

        if (data.feature_importance) {
            const labelMap = {
                stitch_count:'Stitch Count', jumlah_pesanan:'Jml Pesanan',
                kompleksitas:'Kompleksitas', jumlah_warna:'Jml Warna',
                ukuran_desain:'Ukuran Desain', jenis_kain:'Jenis Kain',
            };
            const sorted = Object.entries(data.feature_importance).sort((a,b) => b[1]-a[1]);
            document.getElementById('feature-importance-model').innerHTML = sorted.map(([k,v]) => {
                const pct = Math.round(v * 100);
                return `<div class="bar-row">
                    <div class="bar-row-label" style="font-size:11px;">${labelMap[k]??k}</div>
                    <div class="bar-row-track"><div class="bar-row-fill" style="width:${pct}%">${pct}%</div></div>
                </div>`;
            }).join('');
        }
    })
    .catch(() => {
        document.getElementById('model-status-badge').textContent = '🔴 API Offline';
    });
}

const _origShowPage = window.showPage;
window.showPage = function(id, el) {
    _origShowPage(id, el);
    if (id === 'model') {
        loadModelMetrics();
        if ($.fn.DataTable.isDataTable('#table-evaluasi')) {
            $('#table-evaluasi').DataTable().ajax.reload();
        }
    }
};

if (document.getElementById('page-model')?.classList.contains('active')) {
    loadModelMetrics();
}

// ── RETRAIN ──
async function doRetrain() {
    const btn = document.getElementById('btn-retrain');
    const log = document.getElementById('retrain-log');
    btn.disabled = true;
    btn.innerHTML = '⏳ Melatih model...';
    log.style.display = 'block';
    log.innerHTML = '> Menghubungi Python API...\n';

    try {
        const res = await fetch('/model/retrain', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        });
        const data = await res.json();
        if (data.error) {
            log.innerHTML += '> ❌ Error: ' + data.error + '\n';
            Swal.fire({ icon:'error', title:'Retrain Gagal', text:data.error, confirmButtonColor:'#2d6a4f' });
            return;
        }
        log.innerHTML += '> ✅ Training selesai!\n';
        log.innerHTML += '> R²   : ' + data.r2   + '%\n';
        log.innerHTML += '> MAE  : ' + data.mae  + ' jam\n';
        log.innerHTML += '> RMSE : ' + data.rmse + ' jam\n';
        log.innerHTML += '> MAPE : ' + data.mape + '%\n';
        log.innerHTML += '> Data : ' + data.n_train + ' train / ' + data.n_test + ' test\n';
        log.scrollTop = log.scrollHeight;
        loadModelMetrics();
        if ($.fn.DataTable.isDataTable('#table-evaluasi')) {
            $('#table-evaluasi').DataTable().ajax.reload();
        }
        Swal.fire({
            icon:'success', title:'Model Berhasil Dilatih Ulang! 🎉',
            html:`R²: <b>${data.r2}%</b> | MAE: <b>${data.mae} jam</b> | MAPE: <b>${data.mape}%</b>`,
            confirmButtonColor:'#2d6a4f', timer:5000, timerProgressBar:true,
        });
    } catch(e) {
        log.innerHTML += '> ❌ Gagal terhubung ke API\n';
        Swal.fire({ icon:'error', title:'Koneksi Gagal',
            text:'Pastikan Flask API berjalan di port 5000.', confirmButtonColor:'#2d6a4f' });
    } finally {
        btn.disabled = false;
        btn.innerHTML = '🔄 Latih Ulang Sekarang';
    }
}

// ── UPLOAD CSV ──
let selectedFile = null;

// Drag & drop
const dropZone = document.getElementById('drop-zone');
dropZone.addEventListener('dragover', e => {
    e.preventDefault();
    dropZone.style.background = 'var(--green-pale)';
    dropZone.style.borderColor = 'var(--green-mid)';
});
dropZone.addEventListener('dragleave', () => {
    dropZone.style.background = 'var(--cream)';
    dropZone.style.borderColor = '#b7e4c7';
});
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.style.background = 'var(--cream)';
    dropZone.style.borderColor = '#b7e4c7';
    const file = e.dataTransfer.files[0];
    if (file) handleFileSelect(file);
});

function handleFileSelect(file) {
    if (!file) return;
    if (!file.name.endsWith('.csv')) {
        Swal.fire({ icon:'warning', title:'Format Salah',
            text:'Hanya file .csv yang diterima.', confirmButtonColor:'#2d6a4f' });
        return;
    }
    if (file.size > 10 * 1024 * 1024) {
        Swal.fire({ icon:'warning', title:'File Terlalu Besar',
            text:'Maksimal ukuran file adalah 10MB.', confirmButtonColor:'#2d6a4f' });
        return;
    }

    selectedFile = file;
    const sizeMb = (file.size / 1024).toFixed(1);

    // Tampilkan info file
    document.getElementById('file-name').textContent = file.name;
    document.getElementById('file-info').textContent = sizeMb + ' KB';
    document.getElementById('file-preview').style.display = 'block';
    document.getElementById('btn-upload').disabled = false;

    // Baca dan preview CSV
    const reader = new FileReader();
    reader.onload = e => {
        const text  = e.target.result;
        const lines = text.trim().split('\n');
        const total = lines.length - 1; // minus header
        document.getElementById('file-info').textContent = sizeMb + ' KB — ' + total + ' baris data';
        previewCSV(lines.slice(0, 6)); // header + 5 baris
        validateCSV(lines);
    };
    reader.readAsText(file);
}

function previewCSV(lines) {
    const table = document.getElementById('preview-table');
    let html = '';
    lines.forEach((line, i) => {
        const cols = line.split(',');
        if (i === 0) {
            html += '<tr style="background:var(--green-pale)">' +
                cols.map(c => `<th style="padding:8px 12px;font-size:11px;
                    font-weight:700;color:var(--green-dark);
                    border-bottom:2px solid var(--green-soft);">${c.trim()}</th>`).join('') + '</tr>';
        } else {
            html += '<tr style="border-bottom:1px solid rgba(26,58,42,0.05)">' +
                cols.map(c => `<td style="padding:8px 12px;font-size:12px;">${c.trim()}</td>`).join('') + '</tr>';
        }
    });
    table.innerHTML = html;
    document.getElementById('csv-table-preview').style.display = 'block';
}

function validateCSV(lines) {
    const required = ['jenis_kain','ukuran_desain','jumlah_warna',
                      'stitch_count','jumlah_pesanan','kompleksitas','aktual_jam'];
    const header   = lines[0].toLowerCase().split(',').map(h => h.trim());
    const missing  = required.filter(col => !header.includes(col));
    const validEl  = document.getElementById('csv-validation');
    validEl.style.display = 'block';

    if (missing.length > 0) {
        validEl.innerHTML = `<div class="alert" style="background:#fde8e8;border:1px solid #f5b7b1;
            color:#c0392b;border-radius:12px;padding:12px 16px;font-size:13px;">
            ❌ Kolom wajib tidak ditemukan: <b>${missing.join(', ')}</b><br>
            <small>Pastikan header CSV sesuai template.</small>
        </div>`;
        document.getElementById('btn-upload').disabled = true;
    } else {
        const total = lines.length - 1;
        validEl.innerHTML = `<div class="alert alert-success" style="font-size:13px;">
            ✅ Format valid! <b>${total} baris</b> data siap diupload.
        </div>`;
        document.getElementById('btn-upload').disabled = false;
    }
}

function clearFile() {
    selectedFile = null;
    document.getElementById('csv-input').value = '';
    document.getElementById('file-preview').style.display      = 'none';
    document.getElementById('csv-table-preview').style.display = 'none';
    document.getElementById('csv-validation').style.display    = 'none';
    document.getElementById('btn-upload').disabled = true;
}

async function uploadCSV() {
    if (!selectedFile) return;
    const mode = document.querySelector('input[name="upload-mode"]:checked').value;

    if (mode === 'replace') {
        const confirm = await Swal.fire({
            icon: 'warning',
            title: 'Ganti Semua Data?',
            text: 'Data training lama akan dihapus dan diganti dengan file baru. Lanjutkan?',
            showCancelButton: true,
            confirmButtonColor: '#c0392b',
            cancelButtonColor: '#2d6a4f',
            confirmButtonText: 'Ya, Ganti',
            cancelButtonText: 'Batal',
        });
        if (!confirm.isConfirmed) return;
    }

    const btn = document.getElementById('btn-upload');
    btn.disabled = true;
    btn.innerHTML = '⏳ Mengupload...';

    const formData = new FormData();
    formData.append('file', selectedFile);
    formData.append('mode', mode);

    try {
        const res = await fetch('/model/upload-csv', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData,
        });

        const data = await res.json();

        if (data.success) {
            clearFile();
            Swal.fire({
                icon: 'success',
                title: 'Upload Berhasil! 📂',
                html: `<b>${data.rows_imported}</b> baris berhasil diimport.<br>
                       Total data training: <b>${data.total_rows}</b> baris.<br><br>
                       Klik <b>Latih Ulang</b> untuk update model dengan data baru.`,
                confirmButtonColor: '#2d6a4f',
                confirmButtonText: 'Oke',
            });
        } else {
            Swal.fire({ icon:'error', title:'Upload Gagal',
                text: data.message ?? 'Terjadi kesalahan.', confirmButtonColor:'#2d6a4f' });
        }
    } catch(e) {
        Swal.fire({ icon:'error', title:'Koneksi Gagal',
            text:'Gagal menghubungi server.', confirmButtonColor:'#2d6a4f' });
    } finally {
        btn.disabled = false;
        btn.innerHTML = '📤 Upload & Proses Data';
    }
}

function downloadTemplate() {
    const header = 'jenis_kain,ukuran_desain,jumlah_warna,stitch_count,jumlah_pesanan,kompleksitas,aktual_jam';
    const contoh = [
        '1,2,4,12,50,1,14.2',
        '2,3,6,20,100,2,28.5',
        '3,1,2,8,25,1,8.7',
        '4,3,8,30,75,3,34.0',
        '1,4,10,45,200,3,52.1',
    ].join('\n');

    const keterangan = `\n\n# KETERANGAN:\n` +
        `# jenis_kain   : 1=Katun 2=Polyester 3=Drill 4=Taslan 5=Lainnya\n` +
        `# ukuran_desain: 1=Kecil 2=Sedang 3=Besar 4=SangatBesar\n` +
        `# kompleksitas : 1=Sederhana 2=Menengah 3=Kompleks\n` +
        `# aktual_jam   : durasi produksi aktual dalam jam (wajib diisi)`;

    const blob = new Blob([header + '\n' + contoh + keterangan], { type: 'text/csv' });
    const url  = URL.createObjectURL(blob);
    const a    = document.createElement('a');
    a.href     = url;
    a.download = 'template_data_training.csv';
    a.click();
    URL.revokeObjectURL(url);
}

// ── DATATABLE EVALUASI ──
$(document).ready(function () {
    $('#table-evaluasi').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("data.evaluasi") }}',
            dataSrc: function(json) {
                document.getElementById('eval-count').textContent = json.recordsTotal + ' data';
                return json.data;
            }
        },
        columns: [
            { data: 'DT_RowIndex', orderable:false, searchable:false, width:'40px' },
            { data: 'kode_pesanan' },
            { data: 'aktual_jam',   render: d => '<b>' + d + '</b> jam' },
            { data: 'prediksi_jam', render: d => d + ' jam' },
            { data: null, orderable:false, searchable:false,
              render: r => '±' + Math.abs(r.aktual_jam - r.prediksi_jam).toFixed(1) + ' jam' },
            { data: null, orderable:false, searchable:false,
              render: r => {
                  if (!r.aktual_jam || r.aktual_jam == 0) return '-';
                  const e = (Math.abs(r.aktual_jam - r.prediksi_jam) / r.aktual_jam * 100).toFixed(1);
                  const c = e <= 10 ? '#2d6a4f' : e <= 25 ? '#e67e22' : '#c0392b';
                  return '<b style="color:' + c + '">' + e + '%</b>';
              }
            },
            { data: null, orderable:false, searchable:false,
              render: r => {
                  if (!r.aktual_jam || r.aktual_jam == 0) return '-';
                  const e = Math.abs(r.aktual_jam - r.prediksi_jam) / r.aktual_jam * 100;
                  if (e <= 10) return '<span class="tag tag-green">✅ Akurat</span>';
                  if (e <= 25) return '<span class="tag tag-brown">⚠️ Cukup</span>';
                  return '<span class="tag" style="background:#fde8e8;color:#c0392b;">❌ Deviasi</span>';
              }
            },
        ],
        language: {
            processing: "Memuat data...", search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "_START_ – _END_ dari _TOTAL_ data",
            infoEmpty: "Belum ada data evaluasi",
            infoFiltered: "(disaring dari _MAX_)",
            zeroRecords: "Belum ada data aktual. Isi aktual jam di menu Riwayat terlebih dahulu.",
            paginate: { previous:"‹", next:"›" }
        },
        pageLength: 10,
        order: [[0, 'asc']],
    });
});
</script>
@endpush