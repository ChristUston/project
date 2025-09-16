@extends('master')

@section('content')
<header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
    <div class="container-xl px-4">
        <div class="page-header-content pt-4">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto mt-4">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i class="fas fa-map-marker-alt"></i></div>
                        Kelola Data Perjalanan
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4 mt-n10">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Daftar Perjalanan</span>
            <div class="d-flex gap-2">
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalImport">
                    <i data-feather="upload-cloud"></i> Impor Excel
                </button>
                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalPerjalanan">
                    <i data-feather="plus"></i> Tambah Perjalanan
                </button>
            </div>
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th style="width:5%;">No</th>
                        <th style="width:15%;">Tanggal Mulai</th>
                        <th style="width:15%;">Driver</th>
                        <th style="width:10%;">Waktu Mulai</th>
                        <th style="width:10%;">Lead Time</th>
                        <th style="width:10%;">Poin</th>
                        <th style="width:15%;">Status</th>
                        <th style="width:20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($perjalanans as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_perjalanan)->translatedFormat('d M Y') }}</td>
                        <td>{{ $item->driver->user->name ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }}</td>
                        <td>
                            @php
                                $start = \Carbon\Carbon::parse($item->waktu_mulai);
                                $end = \Carbon\Carbon::parse($item->waktu_selesai_estimasi);
                            @endphp
                            {{ $start->diffForHumans($end, ['parts' => 2, 'short' => true]) }}
                        </td>
                        <td>{{ $item->poin_didapat }}</td>
                        <td>
                            @if ($item->leadtime_tercapai)
                                <span class="badge bg-success">Tercapai</span>
                            @else
                                <span class="badge bg-danger">Tidak Tercapai</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-primary btn-edit" 
                                    data-id="{{ $item->id }}" 
                                    data-driver_id="{{ $item->driver_id }}" 
                                    data-tanggal_perjalanan="{{ \Carbon\Carbon::parse($item->tanggal_perjalanan)->format('Y-m-d') }}"
                                    data-waktu_mulai="{{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }}"
                                    data-tanggal_selesai_estimasi="{{ \Carbon\Carbon::parse($item->waktu_selesai_estimasi)->format('Y-m-d') }}"
                                    data-waktu_selesai_estimasi="{{ \Carbon\Carbon::parse($item->waktu_selesai_estimasi)->format('H:i') }}"
                                    data-tanggal_selesai_aktual="{{ \Carbon\Carbon::parse($item->waktu_selesai_aktual)->format('Y-m-d') }}"
                                    data-waktu_selesai_aktual="{{ \Carbon\Carbon::parse($item->waktu_selesai_aktual)->format('H:i') }}"
                                    data-poin_didapat="{{ $item->poin_didapat }}"
                                    data-keterangan="{{ $item->keterangan }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalPerjalanan">
                                    <i data-feather="edit-2"></i> Edit
                                </button>
                                
                                <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $item->id }}">
                                    <i data-feather="trash-2"></i> Hapus
                                </button>
                                <form id="delete-form-{{ $item->id }}" action="{{ route('perjalanans.destroy', $item->id) }}" method="POST" style="display: none;">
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

{{-- MODAL TAMBAH & EDIT PERJALANAN --}}
<div class="modal fade" id="modalPerjalanan" tabindex="-1" aria-labelledby="modalPerjalananLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title d-flex align-items-center gap-2 text-white" id="modalPerjalananLabel">
                    <i data-feather="plus"></i> <span id="modalPerjalananTitle">Tambah Perjalanan</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formPerjalanan" method="POST">
                @csrf
                <div id="methodField"></div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="driver_id" class="form-label">Driver</label>
                            <select class="form-select" id="driver_id" name="driver_id" required>
                                <option value="" disabled selected>-- Pilih Driver --</option>
                                @foreach ($drivers as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_perjalanan" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="tanggal_perjalanan" name="tanggal_perjalanan" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
                            <input type="time" class="form-control" id="waktu_mulai" name="waktu_mulai" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_selesai_estimasi" class="form-label">Tanggal Selesai Estimasi</label>
                            <input type="date" class="form-control" id="tanggal_selesai_estimasi" name="tanggal_selesai_estimasi" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="waktu_selesai_estimasi" class="form-label">Waktu Selesai Estimasi</label>
                            <input type="time" class="form-control" id="waktu_selesai_estimasi" name="waktu_selesai_estimasi" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_selesai_aktual" class="form-label">Tanggal Selesai Aktual</label>
                            <input type="date" class="form-control" id="tanggal_selesai_aktual" name="tanggal_selesai_aktual">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="waktu_selesai_aktual" class="form-label">Waktu Selesai Aktual</label>
                            <input type="time" class="form-control" id="waktu_selesai_aktual" name="waktu_selesai_aktual">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="poin_didapat" class="form-label">Poin Didapat</label>
                            <input type="number" class="form-control" id="poin_didapat" name="poin_didapat" value="1" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                        </div>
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

{{-- MODAL IMPOR EXCEL --}}
<div class="modal fade" id="modalImport" tabindex="-1" aria-labelledby="modalImportLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title d-flex align-items-center gap-2" id="modalImportLabel">
                    <i data-feather="upload-cloud"></i> Impor Data Perjalanan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formImport" action="{{ route('perjalanans.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file_excel" class="form-label">Pilih File Excel (.xlsx)</label>
                        <input class="form-control" type="file" id="file_excel" name="file_excel" accept=".xlsx,.xls" required>
                        <div class="form-text mt-2">
                            Pastikan format kolom pada file Excel Anda sesuai dengan urutan: driver_id, tanggal_perjalanan, waktu_mulai, waktu_selesai_estimasi, waktu_selesai_aktual, poin_didapat, keterangan.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning btn-sm">
                        <i data-feather="upload"></i> Unggah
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

        const modalPerjalanan = document.getElementById('modalPerjalanan');
        const formPerjalanan = document.getElementById('formPerjalanan');
        const modalPerjalananTitle = document.getElementById('modalPerjalananTitle');
        const methodField = document.getElementById('methodField');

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

        // --- EVENT LISTENER UNTUK MODAL TAMBAH & EDIT PERJALANAN ---
        modalPerjalanan.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const isEdit = button.classList.contains('btn-edit');

            // Reset form
            formPerjalanan.reset();
            methodField.innerHTML = '';

            if (isEdit) {
                // Mode Edit
                modalPerjalananTitle.innerText = "Edit Perjalanan";
                formPerjalanan.action = `{{ url('perjalanans') }}/${button.dataset.id}`;
                methodField.innerHTML = `<input type="hidden" name="_method" value="PUT">`;

                // Isi data lama ke form
                document.getElementById('driver_id').value = button.dataset.driver_id;
                document.getElementById('tanggal_perjalanan').value = button.dataset.tanggal_perjalanan;
                document.getElementById('waktu_mulai').value = button.dataset.waktu_mulai;
                document.getElementById('tanggal_selesai_estimasi').value = button.dataset.tanggal_selesai_estimasi;
                document.getElementById('waktu_selesai_estimasi').value = button.dataset.waktu_selesai_estimasi;
                document.getElementById('poin_didapat').value = button.dataset.poin_didapat;
                document.getElementById('keterangan').value = button.dataset.keterangan;

                // Handle waktu selesai aktual yang opsional
                if (button.dataset.tanggal_selesai_aktual) {
                    document.getElementById('tanggal_selesai_aktual').value = button.dataset.tanggal_selesai_aktual;
                    document.getElementById('waktu_selesai_aktual').value = button.dataset.waktu_selesai_aktual;
                } else {
                    document.getElementById('tanggal_selesai_aktual').value = '';
                    document.getElementById('waktu_selesai_aktual').value = '';
                }

            } else {
                // Mode Tambah
                modalPerjalananTitle.innerText = "Tambah Perjalanan";
                formPerjalanan.action = "{{ route('perjalanans.store') }}";
            }
        });

        // --- SUBMIT FORM PERJALANAN DENGAN AJAX ---
        formPerjalanan.addEventListener('submit', function(event) {
            event.preventDefault();
            
            const formData = new FormData();
            formData.append('_token', this.querySelector('input[name="_token"]').value);
            
            if (this.querySelector('input[name="_method"]')) {
                 formData.append('_method', this.querySelector('input[name="_method"]').value);
            }

            // Ambil dan gabungkan data dari input terpisah
            const driverId = document.getElementById('driver_id').value;
            const tanggalPerjalanan = document.getElementById('tanggal_perjalanan').value;
            const waktuMulai = document.getElementById('waktu_mulai').value;
            const tanggalSelesaiEstimasi = document.getElementById('tanggal_selesai_estimasi').value;
            const waktuSelesaiEstimasi = document.getElementById('waktu_selesai_estimasi').value;
            const tanggalSelesaiAktual = document.getElementById('tanggal_selesai_aktual').value;
            const waktuSelesaiAktual = document.getElementById('waktu_selesai_aktual').value;
            const poinDidapat = document.getElementById('poin_didapat').value;
            const keterangan = document.getElementById('keterangan').value;

            // Tambahkan data ke FormData
            formData.append('driver_id', driverId);
            formData.append('tanggal_perjalanan', tanggalPerjalanan);
            formData.append('waktu_mulai', waktuMulai);
            formData.append('tanggal_selesai_estimasi', tanggalSelesaiEstimasi);
            formData.append('waktu_selesai_estimasi', waktuSelesaiEstimasi);
            formData.append('poin_didapat', poinDidapat);
            formData.append('keterangan', keterangan);

            // Tambahkan data aktual hanya jika diisi
            if (tanggalSelesaiAktual && waktuSelesaiAktual) {
                formData.append('tanggal_selesai_aktual', tanggalSelesaiAktual);
                formData.append('waktu_selesai_aktual', waktuSelesaiAktual);
            }

            const actionUrl = this.action;

            fetch(actionUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => {
                if (response.ok) {
                    return response.json();
                } else {
                    return response.text().then(text => {
                        throw new Error(text);
                    });
                }
            })
            .then(data => {
                if (data.status === 'success') {
                    showSuccessAlert(data.message);
                    const modalInstance = bootstrap.Modal.getInstance(modalPerjalanan);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showErrorAlert(data.message);
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                let errorMessage = 'Terjadi kesalahan saat memproses permintaan.';
                try {
                    const errorData = JSON.parse(error.message);
                    if (errorData.errors) {
                        errorMessage = Object.values(errorData.errors).flat().join('\n');
                    } else if (errorData.message) {
                        errorMessage = errorData.message;
                    }
                } catch (e) {
                    console.error("Failed to parse error message:", e);
                }
                showErrorAlert(errorMessage);
            });
        });

        // --- KONFIRMASI HAPUS DENGAN SWEETALERT ---
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(event) {
                const perjalananId = this.dataset.id;
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data perjalanan ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${perjalananId}`).submit();
                    }
                });
            });
        });

        // Cek jika ada flash message dari session Laravel
        @if(session('success'))
            showSuccessAlert("{{ session('success') }}");
        @endif

        @if(session('error'))
            showErrorAlert("{{ session('error') }}");
        @endif
    });
</script>
@endsection