@extends('user.layout.app')

@section('title', 'Ukm-PSM | Home')

@push('addon-style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .structure-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        border: none;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .card-header-custom {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: none;
        padding: 20px 30px 15px;
    }

    .card-title {
        color: white;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .card-body-custom {
        background: white;
        padding: 25px 30px 30px;
        margin: 0;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    #tableData {
        margin: 0 !important;
        border-collapse: separate;
        border-spacing: 0;
    }

    #tableData thead th {
        background: linear-gradient(135deg, #f8f9fc 0%, #e9ecef 100%);
        color: #495057;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 18px 15px;
        border: none;
        text-align: center;
        position: relative;
    }

    #tableData thead th:first-child {
        border-top-left-radius: 15px;
    }

    #tableData thead th:last-child {
        border-top-right-radius: 15px;
    }

    #tableData tbody td {
        padding: 15px;
        border-bottom: 1px solid #f1f3f4;
        vertical-align: middle;
        font-size: 14px;
    }

    #tableData tbody tr:last-child td {
        border-bottom: none;
    }

    #tableData tbody tr:hover {
        background-color: #f8f9ff;
        transform: translateY(-1px);
        transition: all 0.3s ease;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .avatar {
        position: relative;
        flex-shrink: 0;
    }

    .avatar img,
    .avatar-placeholder {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        object-fit: cover;
        border: 2px solid #e9ecef;
    }

    .avatar-placeholder {
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 16px;
    }

    .user-details h6 {
        margin: 0 0 2px 0;
        font-weight: 600;
        color: #2d3748;
        font-size: 15px;
    }

    .user-details small {
        color: #718096;
        font-size: 13px;
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .status-active {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
    }

    .status-inactive {
        background: linear-gradient(135deg, #f56565, #e53e3e);
        color: white;
    }

    .status-pending {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
    }

    .division-tag {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 500;
    }

    .faculty-info {
        font-weight: 500;
        color: #4a5568;
    }

    .prodi-info {
        font-size: 13px;
        color: #718096;
    }

    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: #a0aec0;
    }

    .no-data i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    .no-data h5 {
        color: #718096;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .no-data p {
        margin: 0;
        font-size: 14px;
    }

    /* DataTables Customization */
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 20px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 8px !important;
        margin: 0 2px;
    }

    .dataTables_wrapper .dataTables_filter input {
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        padding: 8px 15px;
    }

    .dataTables_wrapper .dataTables_length select {
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        padding: 5px 10px;
    }

    @media (max-width: 768px) {
        .content-wrapper {
            padding: 20px 15px !important;
        }

        .container-fluid {
            padding: 0 !important;
        }

        .card-header-custom {
            padding: 15px 20px 10px;
        }

        .card-title {
            font-size: 20px;
        }

        .card-body-custom {
            padding: 20px 15px 25px;
        }

        .user-info {
            gap: 10px;
        }

        .avatar img,
        .avatar-placeholder {
            width: 40px;
            height: 40px;
        }

        .user-details h6 {
            font-size: 14px;
        }
    }

    @media (max-width: 576px) {
        .content-wrapper {
            padding: 15px 10px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper" style="min-height: 100vh; padding: 30px;">
    <div class="container-fluid px-4">
        <div class="structure-card">
            <div class="card-header-custom">
                <h4 class="card-title mb-6">
                    <i class="fas fa-users"></i>
                    Struktur Anggota Organisasi
                </h4>
            </div>

            <div class="card-body-custom">
                <div class="table-container">
                    <div class="table-responsive">
                        <table id="tableData" class="table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th style="width: 200px;">Nama</th>
                                    <th style="width: 140px;">Fakultas</th>
                                    <th style="width: 180px;">Prodi</th>
                                    <th style="width: 120px;">Divisi</th>
                                    <th style="width: 100px;">Status</th>
                                </tr>
                            </thead>
                            <tbody class="flex item-content-center">
                                @forelse ($struktur as $item)
                                <tr>
                                    <td class="text-center">
                                        <span class="fw-bold text-muted">{{ $loop->iteration }}</span>
                                    </td>
                                    <td>
                                        <div class="user-info d-flex gap-3">
                                            <div class="avatar ">
                                                @if($item->gambar && file_exists(public_path($item->gambar)))
                                                <img width="40" height="40" class="rounded-circle" src="{{ asset($item->gambar) }}" alt="{{ $item->user->name }}">
                                                @else
                                                <div class="avatar-placeholder">
                                                    {{ strtoupper(substr($item->user->name, 0, 1)) }}
                                                </div>
                                                @endif
                                            </div>
                                            <div class="user-details">
                                                <h6>{{ $item->user->name }}</h6>
                                                <small>{{ $item->user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="faculty-info">{{ $item->user->fakultas ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="prodi-info">{{ $item->user->prodi ?? '-' }}</span>
                                    </td>
                                    <td>
                                        @if($item->devisi && $item->devisi->nama_devisi)
                                        <span class="division-tag">{{ $item->devisi->nama_devisi }}</span>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($item->status == 'Aktif')
                                        <span class="status-badge status-active">
                                            <i class="fas fa-check-circle"></i> Aktif
                                        </span>
                                        @elseif($item->status == 'Tidak Aktif')
                                        <span class="status-badge status-inactive">
                                            <i class="fas fa-times-circle"></i> Non-Aktif
                                        </span>
                                        @else
                                        <span class="status-badge status-pending">
                                            <i class="fas fa-clock"></i> {{ $item->status ?? 'Pending' }}
                                        </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="no-data">
                                            <i class="fas fa-users-slash"></i>
                                            <h5>Belum Ada Data</h5>
                                            <p>Struktur anggota organisasi belum tersedia.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('addon-script')
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#tableData').DataTable({
            responsive: true,
            pageLength: 15,
            lengthMenu: [
                [10, 15, 25, 50, -1],
                [10, 15, 25, 50, "Semua"]
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                emptyTable: "Tidak ada data struktur organisasi",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ anggota",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 anggota",
                infoFiltered: "(difilter dari _MAX_ total anggota)",
                lengthMenu: "Tampilkan _MENU_ anggota per halaman",
                search: "Cari anggota:",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            },
            columnDefs: [{
                    orderable: false,
                    targets: 0,
                    className: 'text-center'
                },
                {
                    orderable: false,
                    targets: 1
                },
                {
                    className: 'text-center',
                    targets: [0, 5]
                }
            ],
            order: [
                [1, 'asc']
            ], // Sort by name by default
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                '<"row"<"col-sm-12"tr>>' +
                '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            drawCallback: function() {
                // Add some animations
                $('tbody tr').hide().show('slow');
            }
        });

        // Add hover effects
        $('#tableData tbody').on('mouseenter', 'tr', function() {
            $(this).addClass('table-hover-effect');
        }).on('mouseleave', 'tr', function() {
            $(this).removeClass('table-hover-effect');
        });
    });
</script>
@endpush