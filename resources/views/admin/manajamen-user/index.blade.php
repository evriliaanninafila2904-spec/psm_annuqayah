@extends('admin.layout.app')

@section('title', 'Ukm-PSM | User Management')

@push('addon-style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .management-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        border: none;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .card-header-custom {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: none;
        padding: 20px 25px 15px;
    }

    .card-title {
        color: white;
        font-size: 22px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .stats-row {
        display: flex;
        gap: 15px;
        margin-top: 12px;
    }

    .stat-box {
        background: rgba(255, 255, 255, 0.15);
        padding: 8px 15px;
        border-radius: 10px;
        color: white;
        text-align: center;
        min-width: 80px;
    }

    .stat-number {
        font-size: 18px;
        font-weight: 700;
        display: block;
    }

    .stat-label {
        font-size: 11px;
        opacity: 0.9;
        text-transform: uppercase;
    }

    .card-body-custom {
        background: white;
        padding: 25px;
        margin: 0;
    }

    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn-add {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-add:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(72, 187, 120, 0.3);
        color: white;
    }

    .table-wrapper {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    #usersTable {
        margin: 0 !important;
        font-size: 13px;
    }

    #usersTable thead th {
        /* background: linear-gradient(135deg, #f8f9fc 0%, #e9ecef 100%);
        color: #495057; */
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 15px 10px;
        border: none;
        text-align: center;
    }

    #usersTable tbody td {
        padding: 12px 10px;
        border-bottom: 1px solid #f1f3f4;
        vertical-align: middle;
    }

    #usersTable tbody tr:hover {
        background-color: #f8f9ff;
    }

    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 14px;
        flex-shrink: 0;
    }

    .user-info h6 {
        margin: 0 0 2px 0;
        font-weight: 600;
        color: #2d3748;
        font-size: 14px;
    }

    .user-nim {
        color: #718096;
        font-size: 11px;
        background: #f7fafc;
        padding: 1px 6px;
        border-radius: 6px;
        display: inline-block;
    }

    .contact-cell {
        font-size: 12px;
        color: #4a5568;
    }

    .academic-cell {
        text-align: center;
        font-size: 12px;
    }

    .faculty {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 2px;
    }

    .prodi {
        color: #718096;
        background: #edf2f7;
        padding: 2px 8px;
        border-radius: 8px;
        display: inline-block;
    }

    .role-badge,
    .status-badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .role-admin {
        background: linear-gradient(135deg, #f56565, #e53e3e);
        color: white;
    }

    .role-user {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
    }

    .role-member {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
    }

    .status-active {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
    }

    .status-inactive {
        background: linear-gradient(135deg, #a0aec0, #718096);
        color: white;
    }

    .actions-cell {
        display: flex;
        gap: 5px;
        justify-content: center;
    }

    .btn-sm-action {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .btn-edit {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #f56565, #e53e3e);
        color: white;
    }

    .btn-sm-action:hover {
        transform: translateY(-1px);
    }

    /* Edit Modal Styles */
    .modal-content {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 15px 15px 0 0;
        padding: 20px 25px;
    }

    .modal-title {
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .modal-body {
        padding: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-select {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 14px;
    }

    .row {
        margin: 0 -10px;
    }

    .col-md-6 {
        padding: 0 10px;
    }

    .modal-footer {
        border: none;
        padding: 15px 25px 25px;
    }

    .btn-secondary {
        background: #e2e8f0;
        color: #4a5568;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .content-wrapper {
            padding: 15px !important;
        }

        .card-header-custom {
            padding: 15px 20px 10px;
        }

        .card-body-custom {
            padding: 20px 15px;
        }

        .stats-row {
            flex-wrap: wrap;
            gap: 10px;
        }

        .stat-box {
            min-width: 70px;
            padding: 6px 12px;
        }

        .user-cell {
            gap: 8px;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }

        .actions-cell {
            flex-direction: column;
            gap: 3px;
        }

        .btn-sm-action {
            width: 100%;
            height: 25px;
        }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper" style="min-height: 100vh; padding: 25px;">
    <div class="container-fluid px-3">
        <div class="management-card">
            <div class="card-header-custom">
                <h4 class="card-title">
                    <i class="fas fa-users-cog"></i>
                    User Management
                </h4>
                <div class="stats-row">
                    <div class="stat-box">
                        <span class="stat-number">{{ $users->count() }}</span>
                        <span class="stat-label">Total</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-number">{{ $users->where('status_aktif', 1)->count() }}</span>
                        <span class="stat-label">Active</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-number">{{ $users->where('role', 'admin')->count() }}</span>
                        <span class="stat-label">Admins</span>
                    </div>
                </div>
            </div>

            <div class="card-body-custom">
                <div class="action-bar">
                    <a href="{{ route('admin.user-manajemen.create') }}" class="btn-add">
                        <i class="fas fa-plus"></i>
                        Add User
                    </a>
                </div>

                <div class="table-wrapper">
                    <div class="table-responsive">
                        <table id="usersTable" class="table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th style="width: 200px;">User</th>
                                    <th style="width: 120px;">Contact</th>
                                    <th style="width: 150px;">Academic</th>
                                    <th style="width: 80px;">Role</th>
                                    <th style="width: 80px;">Status</th>
                                    <th style="width: 80px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="user-cell">
                                            <div class="user-avatar">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div class="user-info">
                                                <h6>{{ $user->name }}</h6>
                                                @if($user->nim)
                                                <div class="user-nim">{{ $user->nim }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="contact-cell">
                                        <div>{{ $user->email }}</div>
                                        <br>
                                        @if($user->no_whatsapp)
                                        <div class="text-success">
                                            <i class="fab fa-whatsapp"></i> {{ $user->no_whatsapp }}
                                        </div>
                                        @endif
                                    </td>
                                    <td class="academic-cell">
                                        @if($user->fakultas)
                                        <div class="faculty">{{ Str::limit($user->fakultas, 15) }}</div>
                                        @endif
                                        @if($user->prodi)
                                        <div class="prodi">{{ Str::limit($user->prodi, 12) }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($user->role == 'admin')
                                        <span class="role-badge role-admin">
                                            <i class="fas fa-crown"></i> Admin
                                        </span>
                                        @elseif($user->role == 'member')
                                        <span class="role-badge role-member">
                                            <i class="fas fa-user-check"></i> Member
                                        </span>
                                        @else
                                        <span class="role-badge role-user">
                                            <i class="fas fa-user"></i> User
                                        </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($user->status_aktif == 1)
                                        <span class="status-badge status-active">
                                            <i class="fas fa-check"></i> Active
                                        </span>
                                        @else
                                        <span class="status-badge status-inactive">
                                            <i class="fas fa-pause"></i> Inactive
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <a class="btn-sm-action btn-edit" href="{{ route('admin.user-manajemen.edit', $user->id) }}" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.user-manajemen.delete', $user->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn-sm-action btn-delete" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-users-slash fa-2x mb-3 opacity-50"></i>
                                            <h6>No Users Found</h6>
                                            <p class="mb-0">No users registered in the system.</p>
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
<!-- Tambahkan CDN SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#usersTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            },
            columnDefs: [{
                    orderable: false,
                    targets: [0, 6]
                },
                {
                    className: 'text-center',
                    targets: [0, 4, 5, 6]
                }
            ],
            order: [
                [1, 'asc']
            ]
        });
    });


    function deleteUser(userId) {
        Swal.fire({
            title: 'Yakin mau hapus?',
            text: "Data user akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Kirim request ke backend Laravel (contoh pakai fetch)
                fetch(`/admin/user-manajemen/${userId}/delete`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        Swal.fire(
                            'Terhapus!',
                            data.message || 'User berhasil dihapus.',
                            'success'
                        ).then(() => {
                            location.reload(); // reload tabel setelah hapus
                        });
                    })
                    .catch(() => {
                        Swal.fire(
                            'Gagal!',
                            'Terjadi kesalahan saat menghapus.',
                            'error'
                        );
                    });
            }
        });
    }
</script>
@endpush