@extends('admin.layout.app')

@section('title', 'Ukm-PSM | Create User')

@push('addon-style')
<style>
    .required-label::after {
        content: " *";
        color: #e74a3b;
    }

    .card {
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .card-header {
        background-color: #4e73df;
        color: white;
        border-radius: 8px 8px 0 0 !important;
        padding: 12px 20px;
    }

    .btn-primary {
        background-color: #4e73df;
        border-color: #4e73df;
        padding: 8px 16px;
        font-size: 14px;
    }

    .btn-primary:hover {
        background-color: #3a56c4;
        border-color: #3a56c4;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-label {
        font-weight: 500;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .form-control {
        padding: 8px 12px;
        font-size: 14px;
        border-radius: 6px;
    }

    .alert {
        padding: 10px 15px;
        margin-bottom: 15px;
        border-radius: 6px;
        font-size: 14px;
    }
</style>
@endpush

@section('content')


<!-- Content Row -->
<br>
<br>
<div class="mx-auto mt-20" style="width: 80%;">
    <div class="mt-20">
        <div class="card shadow mb-4">
            <div class="card-header py-2 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold" style="font-size: 15px;">Form Tambah User</h6>
                <a href=""
                    class="btn btn-sm btn-light"
                    style="padding: 5px 10px; font-size: 13px;">
                    <i class="fas fa-arrow-left fa-sm"></i> Kembali
                </a>
            </div>

            <div class="card-body" style="padding: 20px;">

                {{-- Tampilkan error --}}
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0" style="font-size: 13px;">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('admin.user-manajemen.store') }}" method="POST">
                    @csrf

                    <!-- Row 1: Name & Email -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label required-label">Nama Lengkap</label>
                                <input type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name"
                                    value="{{ old('name') }}" required>
                                @error('name')
                                <div class="invalid-feedback" style="font-size: 12px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email" class="form-label required-label">Email</label>
                                <input type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email"
                                    value="{{ old('email') }}" required>
                                @error('email')
                                <div class="invalid-feedback" style="font-size: 12px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: NIM & Pondok -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nim" class="form-label required-label">NIM</label>
                                <input type="text"
                                    class="form-control @error('nim') is-invalid @enderror"
                                    id="nim" name="nim"
                                    value="{{ old('nim') }}" required>
                                @error('nim')
                                <div class="invalid-feedback" style="font-size: 12px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pondok" class="form-label">Pondok</label>
                                <input type="text"
                                    class="form-control @error('pondok') is-invalid @enderror"
                                    id="pondok" name="pondok"
                                    value="{{ old('pondok') }}">
                                @error('pondok')
                                <div class="invalid-feedback" style="font-size: 12px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Prodi & Fakultas -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="prodi" class="form-label">Program Studi</label>
                                <input type="text"
                                    class="form-control @error('prodi') is-invalid @enderror"
                                    id="prodi" name="prodi"
                                    value="{{ old('prodi') }}">
                                @error('prodi')
                                <div class="invalid-feedback" style="font-size: 12px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fakultas" class="form-label">Fakultas</label>
                                <input type="text"
                                    class="form-control @error('fakultas') is-invalid @enderror"
                                    id="fakultas" name="fakultas"
                                    value="{{ old('fakultas') }}">
                                @error('fakultas')
                                <div class="invalid-feedback" style="font-size: 12px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Password & Confirm Password -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password" class="form-label required-label">Password</label>
                                <input type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" required>
                                @error('password')
                                <div class="invalid-feedback" style="font-size: 12px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password_confirmation" class="form-label required-label">Konfirmasi Password</label>
                                <input type="password"
                                    class="form-control"
                                    id="password_confirmation"
                                    name="password_confirmation" required>
                            </div>
                        </div>
                    </div>

                    <!-- Row 5: Alamat & WhatsApp -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror"
                                    id="alamat" name="alamat" rows="2">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                <div class="invalid-feedback" style="font-size: 12px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_whatsapp" class="form-label">No. WhatsApp</label>
                                <input type="text"
                                    class="form-control @error('no_whatsapp') is-invalid @enderror"
                                    id="no_whatsapp" name="no_whatsapp"
                                    value="{{ old('no_whatsapp') }}">
                                @error('no_whatsapp')
                                <div class="invalid-feedback" style="font-size: 12px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Row 6: Role -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="role" class="form-label required-label">Role</label>
                                <select class="form-control @error('role') is-invalid @enderror"
                                    id="role" name="role" required>
                                    <option value="">Pilih Role</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="anggota" {{ old('role') == 'anggota' ? 'selected' : '' }}>Anggota</option>
                                </select>
                                @error('role')
                                <div class="invalid-feedback" style="font-size: 12px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="form-group mt-3">
                        <button type="submit" class="btn btn-primary p-2">
                            <i class="fas fa-save fa-sm"></i> Simpan User
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-redo fa-sm"></i> Reset
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('addon-script')
<script>
    $(document).ready(function() {
        // Password strength indicator
        $('#password').on('keyup', function() {
            var password = $(this).val();
            if (password.length >= 8) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        });
    });
</script>
@endpush