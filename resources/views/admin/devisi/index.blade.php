@extends('admin.layout.app')

@section('title', 'UKM Paduan Suara | Data Divisi')

@push('addon-style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --secondary: #7c3aed;
        --success: #10b981;
        --danger: #ef4444;
        --light: #f9fafb;
        --dark: #111827;
        --gray: #6b7280;
        --border: #e5e7eb;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background-color: #f8fafc;
    }

    .content-wrapper {
        padding: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .page-header {
        margin-bottom: 2rem;
    }

    .page-header h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.5rem;
    }

    .page-header p {
        color: var(--gray);
        font-size: 0.9375rem;
    }

    .card {
        border: none;
        border-radius: 0.75rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }

    .card-header {
        background-color: white;
        border-bottom: 1px solid var(--border);
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-title {
        font-weight: 600;
        color: var(--dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.125rem;
    }

    .card-title-icon {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 0.5rem;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border: none;
        font-weight: 500;
        padding: 0.625rem 1.25rem;
        font-size: 0.875rem;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-dark), var(--secondary));
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 0.5rem;
        padding: 1.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border);
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.25rem;
    }

    .stat-label {
        font-size: 0.8125rem;
        color: var(--gray);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 500;
    }

    table.dataTable {
        width: 100% !important;
        margin: 0 !important;
        border-collapse: separate;
        border-spacing: 0;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid var(--border);
        border-radius: 0.5rem;
        padding: 0.5rem 0.875rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    table.dataTable thead th {
        background-color: var(--primary);
        color: white;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 0.875rem 1.25rem;
        border: none;
    }

    table.dataTable tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        font-size: 0.9375rem;
        color: var(--dark);
        border-bottom: 1px solid var(--border);
        background-color: white;
    }

    table.dataTable tbody tr:hover td {
        background-color: #f9fafb;
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.375rem 0.75rem;
        border-radius: 1rem;
    }

    .badge-success {
        background-color: var(--success);
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .btn-icon {
        width: 2rem;
        height: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.5rem;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-icon:hover {
        transform: translateY(-1px);
    }

    .btn-edit {
        background-color: #f59e0b;
        color: white;
    }

    .btn-edit:hover {
        background-color: #e69009;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
    }

    .btn-delete {
        background-color: var(--danger);
        color: white;
    }

    .btn-delete:hover {
        background-color: #dc2626;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
    }

    @media (max-width: 768px) {
        .content-wrapper {
            padding: 1.25rem;
        }

        .card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@if ($message = Session::get('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ $message }}',
            showConfirmButton: false,
            timer: 2000,
            background: 'white',
            backdrop: `
                rgba(79, 70, 229, 0.08)
            `
        });
    });
</script>
@endif

<div class="content-wrapper">
    <div class="page-header">
        <h1>Manajemen Divisi</h1>
        <p>Kelola data divisi UKM Paduan Suara</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">
                <span class="card-title-icon">
                    <i class="mdi mdi-account-group"></i>
                </span>
                Daftar Divisi
            </h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="mdi mdi-plus mr-2"></i>
                Tambah Divisi
            </button>
        </div>

        <div class="card-body">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value">{{ count($devisi) }}</div>
                    <div class="stat-label">Total Divisi</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">{{ collect($devisi)->groupBy('periode')->count() }}</div>
                    <div class="stat-label">Total Periode</div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="tableData" class="table" style="width:100%">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Divisi</th>
                            <th>Deskripsi</th>
                            <th width="15%">Periode</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($devisi as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}.</td>
                            <td class="font-weight-semibold">{{ $item->nama_devisi }}</td>
                            <td class="text-gray-600">{{ Str::limit($item->deskripsi, 60) }}</td>
                            <td class="text-center">
                                <span class="badge badge-success">{{ $item->periode }}</span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon btn-edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal"
                                        data-id="{{ $item->id }}"
                                        title="Edit">
                                        <i class="mdi mdi-pencil-outline"></i>
                                    </button>
                                    <form id="deleteForm-{{ $item->id }}"
                                        action="{{ route('devisi.destroy', $item->id) }}"
                                        method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn-icon btn-delete"
                                            onclick="confirmDelete({{ $item->id }}, event)"
                                            title="Hapus">
                                            <i class="mdi mdi-delete-outline"></i>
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
</div>

@include('admin.devisi.create')
@include('admin.devisi.edit')
<!-- @include('admin.devisi.hapus') -->
@endsection

@push('addon-script')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#tableData').DataTable({
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "Cari divisi...",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ divisi",
                infoEmpty: "Tidak ada data divisi",
                zeroRecords: "Divisi tidak ditemukan",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            },
            columnDefs: [{
                    orderable: true,
                    targets: [4]
                },
                {
                    searchable: false,
                    targets: [0, 4]
                }
            ],
            order: [
                [1, 'asc']
            ],
            dom: '<"top"<"d-flex justify-content-between align-items-center"f<"ms-3"l>>>rt<"bottom"<"d-flex justify-content-between align-items-center"ip>>',
            initComplete: function() {
                $('.dataTables_filter input').addClass('form-control');
                $('.dataTables_length select').addClass('form-select');
            }
        });

        // Tooltips
        $('[title]').tooltip({
            placement: 'top',
            trigger: 'hover'
        });
    });


    function confirmDelete(id, event) {
        event.preventDefault(); // cegah form langsung submit

        Swal.fire({
            title: 'Hapus Divisi?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            background: 'white'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm-' + id).submit();
            }
        });
    }
</script>
@endpush