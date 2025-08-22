@extends('admin.layout.app')

@section('title', 'UKM Paduan Suara | Data Struktur')

@push('addon-style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
<style>
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        border: none;
    }

    .card-header p {
        font-size: 20px;
        font-weight: 600;
        color: #333;
    }

    .btn-rounded {
        border-radius: 20px;
        padding: 6px 16px;
    }

    table th {
        background-color: #f5f6fa;
        text-align: center;
    }

    table td {
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
@foreach (['success', 'delete'] as $msg)
@if ($message = Session::get($msg))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            position: "center",
            icon: "success",
            title: '{{ $message }}',
            showConfirmButton: false,
            timer: 1500
        });
    });
</script>
@endif
@endforeach

<div class="content-wrapper">
    <div class="card mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <p>👤 <strong>Data Struktur UKM</strong></p>
            <button type="button" class="btn btn-primary btn-rounded" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="mdi mdi-plus me-1"></i> Tambah Struktur
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tableData" class="display nowrap table table-striped" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Devisi</th>
                            <th>Status</th>
                            <th>Gambar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($struktur as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ $item->user->name }}</td>
                            <td class="text-center">{{ $item->devisi->nama_devisi }}</td>
                            <td class="text-center">{{ $item->status }}</td>
                            <td class="text-center">
                                {{-- Use asset() to get the correct path for the image --}}
                                <img src="{{ asset($item->gambar) }}" width="60" alt="">
                                {{-- <img src="{{ asset('storage/struktur/' . $item->gambar) }}" alt="" width="60"> --}}
                            </td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm btn-action" data-bs-toggle="modal"
                                    data-bs-target="#editModal" data-id="{{ $item->id }}">
                                    <i class="mdi mdi-pencil-outline"></i>
                                </button>
                                <form action="{{ route('struktur.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm"
                                        onclick="confirmDelete(event, this.form)">
                                        <i class="mdi mdi-delete-outline"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('admin.struktur.create')
@include('admin.struktur.edit')
<!-- @include('admin.struktur.hapus') -->
@endsection

@push('addon-script')
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#tableData').DataTable({
            scrollX: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari struktur..."
            }
        });
    });

    function confirmDelete(event, form) {
        event.preventDefault();
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
@endpush