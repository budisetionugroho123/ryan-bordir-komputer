<!-- PAGE: KELOLA OPERATOR -->
<div class="page" id="page-operator">
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Daftar Pengguna Sistem</div>
        <div class="card-sub">Tambah, ubah, atau hapus akses operator/admin</div>
      </div>
      <button class="btn btn-primary btn-sm" onclick="document.getElementById('modal-operator').showModal()">+ Tambah Pengguna</button>
    </div>
    <div class="table-wrap">
      <table id="table-operator" width="100%">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Role Akses</th>
            <th>Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<!-- MODAL TAMBAH/EDIT OPERATOR -->
<dialog id="modal-operator" style="padding:0;border:none;border-radius:20px;box-shadow:var(--shadow-lg);margin:auto;width:100%;max-width:450px;">
    <div class="card" style="margin:0;box-shadow:none;">
    <div class="card-header" style="margin-bottom:16px;">
        <div>
        <div class="card-title" id="modal-operator-title">Tambah Pengguna</div>
        <div class="card-sub">Isi formulir untuk menyimpan data pengguna</div>
        </div>
        <button onclick="document.getElementById('modal-operator').close()" style="background:transparent;border:none;font-size:18px;cursor:pointer;color:var(--text-muted);">&times;</button>
    </div>

    <form id="form-operator" action="{{ route('operator.store') }}" method="POST">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST">
        <input type="hidden" id="operator_id">

        <div class="form-group" style="margin-bottom:12px;">
            <label>Nama Lengkap</label>
            <input type="text" name="name" id="operator_name" required placeholder="Contoh: Ryan Budi" />
        </div>
        <div class="form-group" style="margin-bottom:12px;">
            <label>Email Address</label>
            <input type="email" name="email" id="operator_email" required placeholder="Contoh: ryan@bordir.line" />
        </div>
        <div class="form-group" style="margin-bottom:12px;">
            <label>Role / Akses</label>
            <select name="role" id="operator_role" required>
                <option value="operator">Operator Produksi</option>
                <option value="admin">Administrator</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom:20px;">
            <label>Password <span id="pwd-hint" class="hint" style="display:none;">(kosongkan jika tidak ingin diubah)</span></label>
            <input type="password" name="password" id="operator_password" placeholder="••••••••" required />
            <span class="hint">Minimal 6 karakter</span>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-operator').close()">Batal</button>
            <button type="submit" class="btn btn-primary" id="btn-save-op">Simpan Data</button>
        </div>
    </form>
    </div>
</dialog>

@push('scripts')
<script>
$(document).ready(function () {
    var tableOperator = $('#table-operator').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("operator.data") }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '5%' },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            {
                data: 'role', name: 'role',
                render: function(data) {
                    if (data === 'admin') {
                        return '<span class="tag tag-blue">Administrator</span>';
                    }
                    return '<span class="tag tag-brown">Operator</span>';
                }
            },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
        language: {
            processing: "Memuat data...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ – _END_ dari _TOTAL_ pengguna",
            infoEmpty: "Tidak ada data",
            infoFiltered: "(disaring dari _MAX_ total)",
            zeroRecords: "Tidak ada pengguna ditemukan",
            paginate: { previous: "‹", next: "›" }
        },
        pageLength: 10,
        order: [[1, 'asc']],
    });
});

function confirmDelete(id, name) {
    Swal.fire({
        icon: 'warning',
        title: 'Hapus Pengguna?',
        html: 'Anda akan menghapus akun <b>' + name + '</b>.<br>Tindakan ini tidak dapat dibatalkan.',
        showCancelButton: true,
        confirmButtonColor: '#991b1b',
        cancelButtonColor: '#2d6a4f',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('del-form-' + id).submit();
        }
    });
}

function editOperator(id, name, email, role) {
    document.getElementById('modal-operator-title').textContent = 'Ubah Pengguna';
    document.getElementById('form-method').value = 'PUT';
    document.getElementById('form-operator').action = '/admin/operator/' + id;

    document.getElementById('operator_name').value = name;
    document.getElementById('operator_email').value = email;
    document.getElementById('operator_role').value = role;

    const pwdInput = document.getElementById('operator_password');
    pwdInput.removeAttribute('required');
    pwdInput.value = '';
    document.getElementById('pwd-hint').style.display = 'inline';

    document.getElementById('modal-operator').showModal();
}

// Reset form upon close
document.getElementById('modal-operator').addEventListener('close', function () {
    document.getElementById('modal-operator-title').textContent = 'Tambah Pengguna';
    document.getElementById('form-method').value = 'POST';
    document.getElementById('form-operator').action = '{{ route("operator.store") }}';
    document.getElementById('form-operator').reset();

    document.getElementById('operator_password').setAttribute('required', 'true');
    document.getElementById('pwd-hint').style.display = 'none';
});
</script>
@if(session('success'))
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil!',
  text: "{{ session('success') }}",
  confirmButtonColor: '#2d6a4f',
  timer: 3000,
  timerProgressBar: true,
});
</script>
@endif
@if($errors->any())
<script>
Swal.fire({
  icon: 'error',
  title: 'Terjadi Kesalahan',
  html: "{{ implode('<br>', $errors->all()) }}",
  confirmButtonColor: '#2d6a4f',
});
</script>
@endif
@endpush
