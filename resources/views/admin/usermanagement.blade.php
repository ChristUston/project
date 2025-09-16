@extends('master')
@section('content')
<header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
    <div class="container-xl px-4">
        <div class="page-header-content pt-4">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto mt-4">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i class="fas fa-user-cog"></i></div>
                        Kelola Akun Pengguna
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4 mt-n10">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Daftar Pengguna</span>
            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalUser">
                <i data-feather="user-plus"></i> Tambah Pengguna
            </button>
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th style="width:5%;">No</th>
                        <th style="width:25%;">Nama</th>
                        <th style="width:25%;">Email</th>
                        <th style="width:15%;">Role</th>
                        <th style="width:30%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->roles->pluck('name')->join(', ') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-primary btn-edit" 
                                    data-id="{{ $item->id }}" 
                                    data-name="{{ $item->name }}" 
                                    data-email="{{ $item->email }}" 
                                    data-role="{{ $item->roles->pluck('name')->first() }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalUser">
                                    <i data-feather="edit-2"></i> Edit
                                </button>
                                
                                <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $item->id }}">
                                    <i data-feather="trash-2"></i> Hapus
                                </button>
                                <form id="delete-form-{{ $item->id }}" action="{{ route('users.destroy', $item->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUser" tabindex="-1" aria-labelledby="modalUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title d-flex align-items-center gap-2 text-white" id="modalUserLabel">
                    <i data-feather="user-plus"></i> <span id="modalUserTitle">Tambah Pengguna</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formUser" method="POST">
                @csrf
                <div id="methodField"></div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-sm" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control form-control-sm" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password
                            <small class="text-muted" id="passwordNote">(Kosongkan jika tidak diubah)</small>
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter">
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password')">
                                <i data-feather="eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <div class="input-group input-group-sm">
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password">
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password_confirmation')">
                                <i data-feather="eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="roles" class="form-label">Role</label>
                        <select class="form-select form-select-sm" id="roles" name="roles[]" required>
                            <option value="" disabled>-- Pilih Role --</option>
                            <option value="driver">Driver</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i data-feather="save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Inisialisasi Feather icons
        feather.replace();
        
        const modalUser = document.getElementById('modalUser');
        const formUser = document.getElementById('formUser');
        const modalTitle = document.getElementById('modalUserTitle');
        const methodField = document.getElementById('methodField');
        const passwordField = document.getElementById('password');
        const passwordConfirmField = document.getElementById('password_confirmation');
        const passwordNote = document.getElementById('passwordNote');

        // --- FUNGSI SWEETALERT ---
        function showSuccessAlert(message) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: message,
                showConfirmButton: false,
                timer: 1500
            });
        }

        function showErrorAlert(message) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: message,
                showConfirmButton: false,
                timer: 2000
            });
        }
        
        // --- EVENT LISTENER UNTUK MODAL TAMBAH & EDIT ---
        modalUser.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const isEdit = button.classList.contains('btn-edit');

            // Reset form
            formUser.reset();
            methodField.innerHTML = '';
            
            // Atur required password
            passwordField.required = !isEdit;
            passwordConfirmField.required = !isEdit;

            if (isEdit) {
                // Mode Edit
                modalTitle.innerText = "Edit Pengguna";
                formUser.action = `{{ url('users') }}/${button.dataset.id}`; // Gunakan `url()` untuk URL yang benar
                methodField.innerHTML = `@method('PUT')`;

                // Isi data lama ke form
                document.getElementById('name').value = button.dataset.name;
                document.getElementById('email').value = button.dataset.email;
                document.getElementById('roles').value = button.dataset.role;

                // Tampilkan catatan password opsional
                if (passwordNote) {
                    passwordNote.style.display = 'inline';
                }

            } else {
                // Mode Tambah
                modalTitle.innerText = "Tambah Pengguna";
                formUser.action = "{{ route('users.store') }}";

                // Sembunyikan catatan password opsional
                if (passwordNote) {
                    passwordNote.style.display = 'none';
                }
            }
        });

                // --- SUBMIT FORM DENGAN AJAX ---
        formUser.addEventListener('submit', function(event) {
            event.preventDefault(); // Mencegah form dari reload halaman
            
            const formData = new FormData(this);
            const actionUrl = this.action;
            
            // Penting: Tambahkan _method ke FormData jika metodenya adalah PUT
            if (this.querySelector('input[name="_method"]')) {
                formData.append('_method', 'PUT');
            }

            fetch(actionUrl, {
                method: 'POST', // Gunakan POST untuk mengirim FormData
                body: formData,
                headers: {
                    // Header ini penting agar Laravel tahu ini permintaan AJAX
                    'X-Requested-With': 'XMLHttpRequest', 
                }
            })
            .then(response => {
                // Ini adalah perbaikan penting: Cek status HTTP sebelum mengurai JSON
                if (response.ok) {
                    return response.json(); // Jika respons OK, parse sebagai JSON
                } else {
                    // Jika respons tidak OK (misal: error validasi 422, atau error server 500)
                    // Lemparkan error agar ditangkap oleh .catch()
                    return response.text().then(text => {
                        throw new Error(text);
                    });
                }
            })
            .then(data => {
                // Blok ini hanya dijalankan jika respons berhasil di-parse sebagai JSON
                if (data.status === 'success') {
                    showSuccessAlert(data.message);
                    // Tutup modal menggunakan Bootstrap 5 (tidak perlu jQuery)
                    const modalInstance = bootstrap.Modal.getInstance(modalUser);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                    // Reload halaman setelah sukses
                    setTimeout(() => {
                        location.reload(); 
                    }, 1000); // Beri jeda 1 detik agar alert sempat terlihat
                } else {
                    // Ini akan menangani respons JSON dengan status 'error'
                    showErrorAlert(data.message);
                }
            })
            .catch(error => {
                // Blok ini menangkap semua error, termasuk error parsing atau dari server
                console.error('Fetch Error:', error);
                
                let errorMessage = 'Terjadi kesalahan saat memproses permintaan.';
                try {
                    // Coba parse pesan error yang dilemparkan
                    const errorData = JSON.parse(error.message);
                    if (errorData.errors) {
                        // Tampilkan pesan error validasi yang lebih detail dari Laravel
                        errorMessage = Object.values(errorData.errors).flat().join('\n');
                    } else if (errorData.message) {
                        errorMessage = errorData.message;
                    }
                } catch (e) {
                    // Jika pesan error bukan JSON, biarkan pesan default
                    console.error("Failed to parse error message:", e);
                }
                showErrorAlert(errorMessage);
            });
        });

        // --- KONFIRMASI HAPUS DENGAN SWEETALERT ---
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(event) {
                const userId = this.dataset.id;
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${userId}`).submit();
                    }
                });
            });
        });
        
        // --- TOGGLE PASSWORD ---
        window.togglePassword = function(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = document.querySelector(`[onclick="togglePassword('${fieldId}')"] i`);
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-feather', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-feather', 'eye');
            }
            feather.replace(); // Perbarui ikon
        };
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Cek jika ada flash message dari session Laravel
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 3000
            });
        @endif
        
        // ... (sisanya dari skrip JavaScript Anda)
        // Letakkan skrip untuk SweetAlert konfirmasi hapus di sini juga
        
    });
</script>
@endsection