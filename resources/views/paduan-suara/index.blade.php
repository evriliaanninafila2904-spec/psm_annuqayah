@extends('admin.layout.app')

@section('title', 'UKM Pendaftar Baru | Data Anggota')

@push('addon-style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .btn-action {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        margin: 0 3px;
    }

    .status-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }

    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }
</style>
@endpush

@section('content')
@if (Session::has('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i> {{ Session::get('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if (Session::has('delete'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-trash-alt me-2"></i> {{ Session::get('delete') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="content-wrapper">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0"><i class="fas fa-users me-2"></i> <strong>Data Pendaftar Baru</strong></h5>
                <small class="text-muted">Kelola pendaftaran anggota baru UKM</small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="fas fa-user-plus me-1"></i> Tambah Anggota
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tableData" class="table table-hover" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama User</th>
                            <th>NIM</th>
                            <th>Prodi</th>
                            <th>Fakultas</th>
                            <th>Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendaftar_baru as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}.</td>
                            <td>
                                <div class="d-flex align-items-center gap-4">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        {{ substr($item->user->name ?? 'U', 0, 1) }}
                                    </div>
                                    <div class="ml-2">
                                        <h6 class="mb-0">{{ $item->user->name ?? '-' }}</h6>
                                        <small class="text-muted">{{ $item->user->email ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->nim ?? '-' }}</td>
                            <td>{{ $item->user->prodi ?? '-' }}</td>
                            <td>{{ $item->user->fakultas ?? '-' }}</td>
                            <td>
                                @if($item->status == 'pending')
                                <span class="status-badge bg-warning text-dark">
                                    <i class="fas fa-clock me-1"></i> Menunggu
                                </span>
                                @elseif($item->status == 'diterima')
                                <span class="status-badge bg-success text-white">
                                    <i class="fas fa-check-circle me-1"></i> Diterima
                                </span>
                                @else
                                <span class="status-badge bg-danger text-white">
                                    <i class="fas fa-times-circle me-1"></i> Ditolak
                                </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    @if($item->status == 'pending')
                                    <form action="{{ route('admin.pendaftar-baru.updateStatus', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="diterima">
                                        <button type="submit" class="btn btn-success btn-action" title="Terima">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.pendaftar-baru.updateStatus', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="ditolak">
                                        <button type="submit" class="btn btn-danger btn-action" title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                    @else
                                    <p>-</p>
                                    @endif


                                    <!-- <form action="{{ route('admin.pendaftaran.setting.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete(this)" class="btn btn-danger btn-action" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form> -->
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit (jika ada) -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal content akan diisi via JavaScript -->
        </div>
    </div>
</div>

@endsection

@push('addon-script')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#tableData').DataTable({
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });

    function confirmDelete(button) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $(button).closest('form').submit();
            }
        });
    }

    // SweetAlert untuk notifikasi
    @if(Session::has('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ Session::get('
        success ') }}',
        timer: 2000,
        showConfirmButton: false
    });
    @endif

    @if(Session::has('delete'))
    Swal.fire({
        icon: 'success',
        title: 'Dihapus',
        text: '{{ Session::get('
        delete ') }}',
        timer: 2000,
        showConfirmButton: false
    });
    @endif
</script>
@endpush