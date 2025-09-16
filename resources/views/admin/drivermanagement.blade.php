@extends('master')

@section('content')
<header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
    <div class="container-xl px-4">
        <div class="page-header-content pt-4">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto mt-4">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i class="fas fa-car-side"></i></div>
                        Kelola Data Driver
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4 mt-n10">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Daftar Driver</span>
            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalDriver">
                <i data-feather="user-plus"></i> Tambah Driver
            </button>
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th style="width:5%;">No</th>
                        <th style="width:15%;">Foto Profil</th>
                        <th style="width:15%;">Nama Pengguna</th>
                        <th style="width:10%;">No. Polisi</th>
                        <th style="width:10%;">NIK</th>
                        <th style="width:15%;">Ekspeditur</th>
                        <th style="width:20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($drivers as $key => $driver)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                @if ($driver->foto_profil)
                                    <img src="{{ asset('storage/' . $driver->foto_profil) }}" alt="Foto Profil" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('path/to/default-image.png') }}" alt="Default" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                @endif
                            </td>
                            <td>{{ $driver->user->name ?? 'N/A' }}</td>
                            <td>{{ $driver->no_polisi }}</td>
                            <td>{{ $driver->nik }}</td>
                            <td>{{ $driver->ekspeditur }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-primary btn-edit" 
                                        data-id="{{ $driver->id }}" 
                                        data-id_driver="{{ $driver->id_driver }}" 
                                        data-no_polisi="{{ $driver->no_polisi }}"
                                        data-nik="{{ $driver->nik }}"
                                        data-ekspeditur="{{ $driver->ekspeditur }}"
                                        data-foto_profil="{{ asset('storage/' . $driver->foto_profil) }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalDriver">
                                        <i data-feather="edit-2"></i> Edit
                                    </button>
                                    
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $driver->id }}">
                                        <i data-feather="trash-2"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah/Edit Driver --}}
<div class="modal fade" id="modalDriver" tabindex="-1" aria-labelledby="modalDriverLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title d-flex align-items-center gap-2 text-white" id="modalDriverLabel">
                    <i data-feather="user-plus"></i> <span id="modalDriverTitle">Tambah Driver</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formDriver" method="POST" enctype="multipart/form-data">
                @csrf
                <div id="methodField"></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="id_driver" class="form-label">Nama Pengguna</label>
                        <select class="form-select form-select-sm" id="id_driver" name="id_driver" required>
                            <option value="" disabled selected>Pilih Pengguna</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="no_polisi" class="form-label">No. Polisi</label>
                        <input type="text" class="form-control form-control-sm" id="no_polisi" name="no_polisi" required>
                    </div>
                    <div class="mb-3">
                        <label for="nik" class="form-label">NIK</label>
                        <input type="text" class="form-control form-control-sm" id="nik" name="nik" required>
                    </div>
                    <div class="mb-3">
                        <label for="ekspeditur" class="form-label">Ekspeditur</label>
                        <input type="text" class="form-control form-control-sm" id="ekspeditur" name="ekspeditur">
                    </div>
                    <div class="mb-3">
                        <label for="foto_profil" class="form-label">Foto Profil</label>
                        <input type="file" class="form-control form-control-sm" id="foto_profil" name="foto_profil">
                        <div id="currentFotoProfil" class="mt-2"></div>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    feather.replace();
    
    const modalDriver = document.getElementById('modalDriver');
    const formDriver = document.getElementById('formDriver');
    const modalTitle = document.getElementById('modalDriverTitle');
    const methodField = document.getElementById('methodField');

    // --- SweetAlert Functions ---
    function showSuccessAlert(message) {
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: message, showConfirmButton: false, timer: 1500 });
    }
    function showErrorAlert(message) {
        Swal.fire({ icon: 'error', title: 'Gagal!', text: message, showConfirmButton: false, timer: 2000 });
    }

    // --- MODAL & FORM LOGIC ---
    modalDriver.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const isEdit = button.classList.contains('btn-edit');

        formDriver.reset();
        methodField.innerHTML = '';
        document.querySelectorAll('#formDriver input[name="_method"]').forEach(e => e.remove());
        document.querySelectorAll('#formDriver input[name="id_driver"][type="hidden"]').forEach(e => e.remove());

        if (isEdit) {
            modalTitle.innerText = "Edit Driver";
            formDriver.action = `/drivers/${button.dataset.id}`;
            methodField.innerHTML = `<input type="hidden" name="_method" value="PUT">`;

            document.getElementById('id_driver').value = button.dataset.id_driver;
            document.getElementById('no_polisi').value = button.dataset.no_polisi;
            document.getElementById('nik').value = button.dataset.nik;
            document.getElementById('ekspeditur').value = button.dataset.ekspeditur;

            // Foto profil
            document.getElementById('currentFotoProfil').innerHTML = `
                <p>Foto saat ini:</p>
                <img src="${button.dataset.foto_profil}" alt="Foto Profil" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
            `;

            // Disable select tapi tetap kirim value
            const select = document.getElementById('id_driver');
            select.disabled = true;
            formDriver.insertAdjacentHTML('beforeend', `<input type="hidden" name="id_driver" value="${button.dataset.id_driver}">`);
        } else {
            modalTitle.innerText = "Tambah Driver";
            formDriver.action = "{{ route('drivers.store') }}";
            document.getElementById('id_driver').disabled = false;
            document.getElementById('currentFotoProfil').innerHTML = '';
        }
    });

    // --- SUBMIT FORM (CREATE & UPDATE) WITH AJAX ---
    formDriver.addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        const actionUrl = this.action;
        const isEdit = this.querySelector('input[name="_method"]');

        if (isEdit) formData.append('_method', 'PUT');

        fetch(actionUrl, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.ok ? response.json() : response.json().then(err => {throw err}))
        .then(data => {
            if (data.status === 'success') {
                showSuccessAlert(data.message);
                bootstrap.Modal.getInstance(modalDriver)?.hide();
                setTimeout(() => location.reload(), 1500);
            } else {
                showErrorAlert(data.message);
            }
        })
        .catch(error => {
            let msg = error.message || 'Terjadi kesalahan.';
            if (error.errors) msg = Object.values(error.errors).flat().join('\n');
            showErrorAlert(msg);
        });
    });

    // --- DELETE WITH SWEETALERT ---
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const driverId = this.dataset.id;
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
                    fetch(`/drivers/${driverId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.ok ? response.json() : response.json().then(err => {throw err}))
                    .then(data => {
                        if (data.status === 'success') {
                            showSuccessAlert(data.message);
                            setTimeout(() => location.reload(), 1500);
                        } else {
                            showErrorAlert(data.message);
                        }
                    })
                    .catch(error => {
                        let msg = error.message || 'Terjadi kesalahan saat menghapus.';
                        if (error.errors) msg = Object.values(error.errors).flat().join('\n');
                        showErrorAlert(msg);
                    });
                }
            });
        });
    });
});
</script>
@endsection
