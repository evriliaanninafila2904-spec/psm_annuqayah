@extends('admin.layout.app')

@section('title', 'Pengaturan Pendaftaran | Dashboard')

@push('addon-style')
<style>
    .settings-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .settings-header {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
        padding: 1.5rem;
    }

    .settings-body {
        padding: 2rem;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .form-control {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    .btn-primary {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        border: none;
        padding: 0.75rem 2rem;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .period-list {
        margin-top: 2rem;
    }

    .period-item {
        background: #f9fafb;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        border-left: 4px solid #4f46e5;
    }

    .period-active {
        border-left-color: #10b981;
        background: #f0fdf4;
    }

    .period-expired {
        border-left-color: #ef4444;
        background: #fef2f2;
    }

    .status-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .settings-body {
            padding: 1.5rem;
        }
    }
</style>
@endpush
@foreach (['success', 'update'] as $msg)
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

@section('content')
<div class="content-wrapper">
    <div class="settings-card">
        <div class="settings-header">
            <h3 class="mb-0"><i class="fas fa-cogs me-2"></i>Pengaturan Pendaftaran</h3>
            <p class="mb-0 mt-2 opacity-75">Kelola periode pendaftaran anggota baru</p>
        </div>

        <div class="settings-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center" role="alert">
                <div>
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif


            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> Terdapat kesalahan dalam pengisian form
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <form action="{{ route('admin.pendaftaran.setting.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-12 mb-4">
                        <h5 class="mb-3"><i class="fas fa-plus-circle me-2 text-primary"></i>Buat Periode Baru</h5>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="nama_kegiatan" class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kegiatan" id="nama_kegiatan"
                            class="form-control @error('nama_kegiatan') is-invalid @enderror"
                            value="{{ old('nama_kegiatan') }}"
                            placeholder="Contoh: Pendaftaran Anggota Baru 2024" required>
                        @error('nama_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="mulai" id="mulai"
                            class="form-control @error('mulai') is-invalid @enderror"
                            value="{{ old('mulai') }}" required>
                        @error('mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="berakhir" class="form-label">Tanggal Berakhir <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="berakhir" id="berakhir"
                            class="form-control @error('berakhir') is-invalid @enderror"
                            value="{{ old('berakhir') }}" required>
                        @error('berakhir')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Pengaturan
                        </button>
                    </div>
                </div>
            </form>

            @if($periods->count() > 0)
            <div class="period-list mt-5">
                <h5 class="mb-4"><i class="fas fa-history me-2 text-primary"></i>Periode Pendaftaran Terdahulu</h5>

                @foreach($periods as $period)
                <div class="period-item @if($period->isActive()) period-active @elseif($period->isExpired()) period-expired @endif">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1">{{ $period->nama_kegiatan }}</h6>

                            <p class="mb-3 text-muted small">
                                <i class="far fa-calendar-alt me-1"></i>
                                {{ \Carbon\Carbon::parse($period->mulai)->translatedFormat('d F Y H:i') }} -
                                {{ \Carbon\Carbon::parse($period->berakhir)->translatedFormat('d F Y H:i') }}
                            </p>
                            <span class="status-badge
    @if($period->isActive()) bg-success text-white
    @elseif($period->isExpired()) bg-danger text-white
    @else bg-secondary text-white @endif">
                                @if($period->isActive())
                                <i class="fas fa-play-circle me-1"></i> Sedang Berjalan
                                @elseif($period->isExpired())
                                <i class="fas fa-times-circle me-1"></i> Berakhir
                                @else
                                <i class="fas fa-clock me-1"></i> Akan Datang
                                @endif
                            </span>



                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editModal{{ $period->id }}">
                                        <i class="fas fa-edit me-2"></i>Edit
                                    </a>
                                </li>
                                <!-- <li>
                                    <form action="{{ route('admin.pendaftaran.setting.destroy', $period->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger"
                                            onclick="return confirm('Yakin ingin menghapus periode ini?')">
                                            <i class="fas fa-trash me-2"></i>Hapus
                                        </button>
                                    </form>
                                </li> -->
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Modal Edit -->
                <div class="modal fade" id="editModal{{ $period->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $period->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content rounded-3">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="editModalLabel{{ $period->id }}">
                                    <i class="fas fa-edit me-2"></i>Edit Periode Pendaftaran
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('admin.pendaftaran.setting.update', $period->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="nama_kegiatan{{ $period->id }}" class="form-label">Nama Kegiatan</label>
                                        <input type="text" name="nama_kegiatan" id="nama_kegiatan{{ $period->id }}"
                                            class="form-control" value="{{ $period->nama_kegiatan }}" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="mulai{{ $period->id }}" class="form-label">Tanggal Mulai</label>
                                            <input type="datetime-local" name="mulai" id="mulai{{ $period->id }}"
                                                class="form-control"
                                                value="{{ \Carbon\Carbon::parse($period->mulai)->format('Y-m-d\TH:i') }}"
                                                required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="berakhir{{ $period->id }}" class="form-label">Tanggal Berakhir</label>
                                            <input type="datetime-local" name="berakhir" id="berakhir{{ $period->id }}"
                                                class="form-control"
                                                value="{{ \Carbon\Carbon::parse($period->berakhir)->format('Y-m-d\TH:i') }}"
                                                required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i>Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="alert alert-info mt-5">
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle fa-2x me-3"></i>
                    <div>
                        <h5 class="mb-1">Belum Ada Periode Pendaftaran</h5>
                        <p class="mb-0">Silakan buat periode pendaftaran baru menggunakan form di atas.</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>



@endsection

@push('addon-script')
<script>
    // Validasi tanggal
    document.addEventListener('DOMContentLoaded', function() {
        const mulaiInput = document.getElementById('mulai');
        const berakhirInput = document.getElementById('berakhir');

        // Set minimum date to today
        const today = new Date();
        const offset = today.getTimezoneOffset();
        today.setMinutes(today.getMinutes() - offset);
        const minDate = today.toISOString().slice(0, 16);

        mulaiInput.min = minDate;

        // Update end date min when start date changes
        mulaiInput.addEventListener('change', function() {
            berakhirInput.min = this.value;

            // If end date is before start date, reset it
            if (berakhirInput.value && berakhirInput.value < this.value) {
                berakhirInput.value = this.value;
            }
        });

        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const mulai = new Date(mulaiInput.value);
            const berakhir = new Date(berakhirInput.value);

            if (berakhir <= mulai) {
                e.preventDefault();
                alert('Tanggal berakhir harus setelah tanggal mulai!');
                berakhirInput.focus();
            }
        });
    });
</script>
@endpush