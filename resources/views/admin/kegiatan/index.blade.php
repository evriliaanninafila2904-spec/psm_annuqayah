@extends('admin.layout.app')

@section('title', 'UKM Paduan Suara | Data Kegiatan')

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

    .dataTables_wrapper .dataTables_filter input {
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 6px;
    }

    table th {
        background-color: #f5f6fa;
        color: #333;
        font-weight: 600;
        text-align: center;
    }

    table td {
        vertical-align: middle;
    }

    .btn-action i {
        font-size: 16px;
    }
</style>
@endpush

@section('content')
{{-- SweetAlert Feedback --}}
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
            <p>📅 <strong>Data Kegiatan UKM</strong></p>
            <button type="button" class="btn btn-primary btn-rounded" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="mdi mdi-calendar-plus me-1"></i> Tambah Kegiatan
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tableData" class="display nowrap table table-striped" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kegiatan</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Lokasi</th>
                            <th>Jenis</th>
                            <th>Deskripsi</th>
                            <th>Dibuat Oleh</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kegiatan as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_kegiatan }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ $item->jenis_kegiatan }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td>{{ $item->creator->name ?? '-' }}</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm btn-action" data-bs-toggle="modal"
                                    data-bs-target="#editModal" data-id="{{ $item->id }}">
                                    <i class="mdi mdi-pencil-outline"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $item->id }})"
                                    data-bs-toggle="modal" data-bs-target="#hapusModal">
                                    <i class="mdi mdi-delete-outline"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('admin.kegiatan.create')
@include('admin.kegiatan.edit')
@include('admin.kegiatan.hapus')
@endsection

@push('addon-script')
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#tableData').DataTable({
            scrollX: true,
            autoWidth: false,
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kegiatan..."
            }
        });
    });
</script>
@endpush