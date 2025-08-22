@extends('admin.layout.app')

@section('title', 'UKM Paduan Suara | Kirim Notifikasi')

@push('addon-style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
<style>
    .container {
        margin-top: 30px;
        max-width: 800px;
    }

    h3 {
        font-size: 26px;
        font-weight: bold;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
    }

    input[type="text"],
    textarea,
    select {
        width: 100%;
        border: 1px solid #ccc;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 14px;
        transition: all 0.3s ease-in-out;
    }

    input[type="text"]:focus,
    textarea:focus,
    select:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    }

    textarea {
        resize: vertical;
        min-height: 120px;
    }

    button[type="submit"] {
        background-color: #007bff;
        color: #fff;
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        font-size: 16px;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
        background-color: #0056b3;
    }

    .card {
        background: #fff;
        border: none;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }
</style>
@endpush

@section('content')
{{-- SweetAlert Feedback --}}
@foreach (['success', 'error'] as $msg)
@if ($message = Session::get($msg))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            position: "center",
            icon: "{{ $msg }}",
            title: '{{ $message }}',
            showConfirmButton: false,
            timer: 1500
        });
    });
</script>
@endif
@endforeach

<div class="container">
    <div class="card">
        <h3>Kirim Notifikasi ke User</h3>
        <form action="{{ route('notifikasi.kirim') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="judul">Judul</label>
                <input type="text" name="judul" id="judul" placeholder="Masukkan judul notifikasi">
            </div>

            <div class="form-group">
                <label for="isi_pesan">Isi Pesan</label>
                <textarea name="isi_pesan" id="isi_pesan" placeholder="Tulis isi pesan notifikasi"></textarea>
            </div>

            <div class="form-group">
                <label for="jenis">Jenis Notifikasi</label>
                <select name="jenis" id="jenis">
                    <option value="kegiatan">Kegiatan</option>
                    <option value="materi">Materi</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label for="via">Kirim Melalui</label>
                <select name="via" id="via">
                    <!-- <option value="whatsapp">WhatsApp</option> -->
                    <option value="email">Email</option>
                </select>
            </div>

            <div class="form-group">
                <label for="user_id">Kirim ke User</label>
                <select name="user_id" id="user_id">
                    <option value="">-- Kirim ke semua --</option>
                    @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group text-end">
                <button type="submit">Kirim Notifikasi</button>
            </div>
        </form>
        <!-- <h2>Scan QR WhatsApp</h2>
        @if(!empty($qr))
        <img src="{{ $qr }}" alt="QR WhatsApp" style="max-width:300px;" />
        <p>Scan QR ini dengan aplikasi WhatsApp untuk login.</p>
        @else
        <p>Tidak ada QR tersedia atau sudah login.</p>
        @endif -->

    </div>
</div>
@endsection