<!-- PAGE: RIWAYAT -->
<div class="page" id="page-riwayat">
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Riwayat Data Produksi</div>
        <div class="card-sub">Data historis untuk pelatihan model</div>
      </div>
      <button class="btn btn-primary btn-sm" onclick="showPage('prediksi', null)">+ Tambah Data</button>
    </div>
    <div class="table-wrap">
      <table id="table-riwayat" class="dataTable" width="100%">
        <thead>
          <tr>
            <th class="text-center">No</th>
            <th>Kode</th>
            <th>Pelanggan</th>
            <th>Jenis Kain</th>
            <th>Ukuran</th>
            <th class="text-center">Warna</th>
            <th class="text-right">Stitch (k)</th>
            <th class="text-right">Pesanan</th>
            <th>Kompleksitas</th>
            <th class="text-center">Prediksi (jam)</th>
            <th class="text-center">Aktual (jam)</th>
            <th class="text-center">Error</th>
            <th class="text-center">Penilaian</th>
            <th class="text-center">Status</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<!-- MODAL ISI AKTUAL JAM -->
<div id="modal-aktual" style="
    display:none; position:fixed; inset:0; z-index:9999;
    background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
  <div style="background:white; border-radius:20px; padding:32px; width:400px; box-shadow:0 20px 60px rgba(0,0,0,0.2);">
    <div style="font-size:18px; font-weight:700; color:#1a3a2a; margin-bottom:6px;">✏️ Isi Durasi Aktual</div>
    <div style="font-size:13px; color:#5a7a68; margin-bottom:24px;">
      Masukkan durasi produksi aktual setelah produksi selesai
    </div>

    <input type="hidden" id="aktual-id" />

    <div style="margin-bottom:16px;">
      <label style="font-size:13px; font-weight:600; color:#1a3a2a; display:block; margin-bottom:6px;">
        Durasi Aktual (jam)
      </label>
      <input type="number" id="aktual-jam-input" min="0.1" step="0.1"
        placeholder="Contoh: 14.5"
        style="width:100%; padding:11px 14px; border:1.5px solid #d4e8dc;
               border-radius:10px; font-size:14px; outline:none;" />
      <div style="font-size:11px; color:#5a7a68; margin-top:4px;">
        💡 1 hari kerja = 8 jam. Contoh: 1 hari 6 jam = 14 jam
      </div>
    </div>

    <!-- Preview konversi hari -->
    <div id="aktual-preview" style="
        background:#d8f3dc; border-radius:10px; padding:12px 16px;
        font-size:13px; color:#1a3a2a; margin-bottom:20px; display:none;">
    </div>

    <div style="display:flex; gap:12px;">
      <button onclick="simpanAktual()"
        style="flex:1; padding:12px; background:#2d6a4f; color:white;
               border:none; border-radius:10px; font-weight:600; cursor:pointer; font-size:14px;">
        💾 Simpan
      </button>
      <button onclick="tutupModalAktual()"
        style="flex:1; padding:12px; background:#d8f3dc; color:#1a3a2a;
               border:none; border-radius:10px; font-weight:600; cursor:pointer; font-size:14px;">
        Batal
      </button>
    </div>
  </div>
</div>

@push('scripts')
<script>
$(document).ready(function () {
    $('#table-riwayat').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("data.riwayat") }}',
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false, width: '30px', className: 'text-center' },
            { data: 'kode_pesanan', className: 'font-bold' },
            { data: 'nama_pelanggan', defaultContent: '-' },
            { data: 'jenis_kain_label', name: 'jenis_kain' },
            { data: 'ukuran_label', name: 'ukuran_desain' },
            { data: 'jumlah_warna', className: 'text-center' },
            { data: 'stitch_count', className: 'text-right',
              render: d => parseFloat(d).toFixed(0) },
            { data: 'jumlah_pesanan', className: 'text-right',
              render: d => '<b>' + parseInt(d) + '</b> <small>pcs</small>' },
            { data: 'kompleksitas_label', name: 'kompleksitas' },
            { data: 'prediksi_jam', className: 'text-center',
              render: d => {
                  const hari = Math.floor(d / 8);
                  const sisa = (d % 8).toFixed(1);
                  const teks = hari > 0 ? hari + 'h ' + sisa + 'j' : sisa + 'j';
                  return '<b style="color:#2d6a4f">' + d + ' jam</b><br><small style="color:#5a7a68">(' + teks + ')</small>';
              }
            },
            { data: 'aktual_display', name: 'aktual_jam', className: 'text-center', orderable: false },
            { data: 'error_val', className: 'text-center', orderable: false },
            { data: 'penilaian', className: 'text-center', orderable: false, searchable: false },
            { data: 'status_badge', name: 'status', className: 'text-center', orderable: false },
            { data: 'action', orderable: false, searchable: false, className: 'text-center' },
        ],
        language: {
            processing: "Memuat data...",
            search: "Cari:",
            lengthMenu: "Tampil _MENU_",
            info: "_START_ – _END_ dari _TOTAL_",
            infoEmpty: "0",
            infoFiltered: "(dari _MAX_)",
            zeroRecords: "Data tidak ditemukan",
            paginate: { previous: "‹", next: "›" }
        },
        pageLength: 10,
        order: [[0, 'asc']],
        scrollX: true,
    });
});

// ─── MODAL AKTUAL ───
function editAktual(id, aktualSaatIni) {
    document.getElementById('aktual-id').value = id;
    document.getElementById('aktual-jam-input').value = aktualSaatIni !== null ? aktualSaatIni : '';
    document.getElementById('aktual-preview').style.display = 'none';
    document.getElementById('modal-aktual').style.display = 'flex';
}

function tutupModalAktual() {
    document.getElementById('modal-aktual').style.display = 'none';
}

// Preview konversi hari saat ketik
document.getElementById('aktual-jam-input').addEventListener('input', function () {
    const jam    = parseFloat(this.value);
    const preview = document.getElementById('aktual-preview');
    if (!isNaN(jam) && jam > 0) {
        const hari  = Math.floor(jam / 8);
        const sisa  = (jam % 8).toFixed(1);
        let teks    = '';
        if (hari === 0)       teks = sisa + ' jam';
        else if (sisa == 0)   teks = hari + ' hari kerja';
        else                  teks = hari + ' hari ' + sisa + ' jam kerja';
        preview.innerHTML  = '📅 Setara: <b>' + teks + '</b> <small>(asumsi 8 jam/hari)</small>';
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
});

async function simpanAktual() {
    const id  = document.getElementById('aktual-id').value;
    const jam = document.getElementById('aktual-jam-input').value;

    if (!jam || parseFloat(jam) <= 0) {
        Swal.fire({ icon: 'warning', title: 'Input tidak valid', text: 'Masukkan durasi aktual yang benar.', confirmButtonColor: '#2d6a4f' });
        return;
    }

    try {
        const res = await fetch('/produksi/' + id + '/aktual', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ aktual_jam: parseFloat(jam) })
        });

        const result = await res.json();

        if (result.success) {
            tutupModalAktual();
            $('#table-riwayat').DataTable().ajax.reload();
            Swal.fire({
                icon: 'success',
                title: 'Tersimpan!',
                html: 'Aktual: <b>' + jam + ' jam</b><br>Error: <b>±' + result.error_jam + ' jam (' + result.error_pct + '%)</b>',
                confirmButtonColor: '#2d6a4f',
                timer: 3000,
                timerProgressBar: true,
            });
        }
    } catch (e) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan.', confirmButtonColor: '#2d6a4f' });
    }
}

// Tutup modal klik di luar
document.getElementById('modal-aktual').addEventListener('click', function (e) {
    if (e.target === this) tutupModalAktual();
});
</script>
@endpush