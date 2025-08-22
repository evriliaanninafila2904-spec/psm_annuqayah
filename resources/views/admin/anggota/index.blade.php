@extends('admin.layout.app')

@section('title', 'UKM Paduan Suara | Data Anggota')

@push('addon-style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
@endpush

@section('content')
@foreach (['success', 'delete'] as $msg)
@if (Session::has($msg))
<script>
    Swal.fire({
        position: "center",
        icon: "success",
        title: "{{ $message }}",
        showConfirmButton: false,
        timer: 1500
    });
</script>
@endif
@endforeach

<div class="content-wrapper">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <p>👥 <strong>Data Anggota</strong></p>
            <!-- <button type="button" class="btn btn-primary btn-rounded" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="mdi mdi-account-plus me-1"></i> Tambah Anggota
            </button> -->
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tableData" class="display nowrap table table-striped" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama User</th>
                            <th>NIM</th>
                            <th>Jurusan</th>
                            <th>Fakultas</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($anggota as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>{{ $item->user->nim }}</td>
                            <td>{{ $item->user->prodi }}</td>
                            <td>{{ $item->user->fakultas }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin.pendaftar-baru.keluarkan', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="keluarkan"
                                        onclick="return confirm('Yakin ingin mengeluarkan dari Paduan suara?')"
                                        class="btn btn-danger btn-sm">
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

@include('admin.anggota.create')
{{-- @include('admin.anggota.edit') --}}
@endsection

@push('addon-script')
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#tableData').DataTable({
            scrollX: true
        });
    });

    $(document).on('click', '.btn-action', function() {
        var id = $(this).data('id');
        $.get('/admin/anggota/' + id + '/edit', function(data) {
            $('#edit_id').val(data.id);
            $('#edit_nim').val(data.nim);
            $('#edit_jurusan').val(data.jurusan);
            $('#edit_angkatan').val(data.angkatan);
            $('#edit_posisi_suara').val(data.posisi_suara);
            $('#editForm').attr('action', '/admin/anggota/update/' + data.id);
        });
    });
</script>
@endpush