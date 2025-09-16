@extends('master')
@section('content')
<header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
    <div class="container-xl px-4">
        <div class="page-header-content pt-4">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto mt-4">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="user-check"></i></div>
                        Kelola Akses Pengguna
                    </h1>
                    <div class="page-header-subtitle">Atur peran dan izin untuk setiap pengguna.</div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4 mt-n10">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Daftar Pengguna</span>
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th style="width:5%;">No</th>
                        <th style="width:25%;">Nama</th>
                        <th style="width:25%;">Email</th>
                        <th style="width:15%;">Peran</th>
                        <th style="width:30%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Loop data pengguna dari controller --}}
                    @foreach ($users as $key => $user)
                    <tr>
                        <td>{{ $key + 1}}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                {{-- Tombol Edit Akses --}}
                                <button class="btn btn-sm btn-primary btn-edit-access" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalAkses"
                                    data-id="{{ $user->id }}" 
                                    data-name="{{ $user->name }}" 
                                    data-roles="{{ $user->roles->pluck('name')->first() }}"
                                    data-permissions="{{ json_encode($user->permissions->pluck('name')) }}">
                                    <i data-feather="edit-2"></i> Edit Akses
                                </button>
                                
                                {{-- Tombol Hapus Pengguna --}}
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data pengguna {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i data-feather="trash-2"></i> Hapus
                                    </button>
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

<div class="modal fade" id="modalAkses" tabindex="-1" aria-labelledby="modalAksesLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title d-flex align-items-center gap-2 text-white" id="modalAksesLabel">
                    <i data-feather="lock"></i> Atur Akses Pengguna <span id="userName"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formAkses" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="roles" class="form-label">Pilih Peran (Role)</label>
                        <select class="form-select" id="roleSelect" name="roles[]" required>
                            <option value="" disabled selected>-- Pilih Peran --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Setiap pengguna wajib memiliki satu peran.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Izin Tambahan (Permissions)</label>
                        <small class="form-text text-muted">(Opsional, untuk izin di luar peran)</small>
                        <div id="permissionsCheckbox" class="mt-2">
                            {{-- Checkbox permissions akan diisi oleh JavaScript --}}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i data-feather="save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        feather.replace();

        const modalAkses = document.getElementById('modalAkses');
        const formAkses = document.getElementById('formAkses');
        const roleSelect = document.getElementById('roleSelect');
        const permissionsContainer = document.getElementById('permissionsCheckbox');

        // Event listener saat tombol "Edit Akses" ditekan
        modalAkses.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const userId = button.dataset.id;
            const userName = button.dataset.name;
            const userRole = button.dataset.roles;
            const userPermissions = JSON.parse(button.dataset.permissions);

            // Perbarui judul modal dengan nama pengguna
            document.getElementById('userName').innerText = userName;
            
            // Atur action form
            formAkses.action = `/users/${userId}`;
            
            // Atur nilai dropdown role
            roleSelect.value = userRole || '';

            // Buat dan isi checkbox permissions
            permissionsContainer.innerHTML = ''; // Kosongkan container
            
            const allPermissions = @json($permissions); // Ambil data permissions dari controller
            allPermissions.forEach(permission => {
                const isChecked = userPermissions.includes(permission.name);
                permissionsContainer.innerHTML += `
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="permissions[]" id="permission-${permission.id}" value="${permission.name}" ${isChecked ? 'checked' : ''}>
                        <label class="form-check-label" for="permission-${permission.id}">
                            ${permission.name}
                        </label>
                    </div>
                `;
            });
            feather.replace(); // Perbarui ikon di dalam modal
        });
    });
</script>
@endsection
