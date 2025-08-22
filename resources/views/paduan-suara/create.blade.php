@extends('user.layout.app')

@section('title', 'Ukm-PSM | Pendaftaran Paduan Suara')

@section('content')
<div class="container mt-5 mb-10">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Pendaftaran Paduan Suara</h4>
        </div>
        <div class="card-body">
            @if($activePeriod)
            <div class="alert alert-info">
                <h5>Periode: {{ $activePeriod->nama_kegiatan }}</h5>
                <p class="mb-0">
                    <i class="far fa-calendar-alt me-2"></i>
                    {{ $activePeriod->mulai->translatedFormat('d F Y H:i') }} -
                    {{ $activePeriod->berakhir->translatedFormat('d F Y H:i') }}
                </p>
            </div>
            @endif

            @if($message)
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> {{ $message }}
            </div>
            @endif

            @if($showForm)
            {{-- Form daftar --}}
            <form action="{{ route('pendaftaran.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama"
                        value="{{ Auth::user()->name }}" readonly>
                </div>

                <div class="mb-3">
                    <label for="alasan" class="form-label">Alasan Mendaftar</label>
                    <textarea class="form-control" id="alasan" name="alasan" rows="3" required></textarea>
                    <small><i>minimal 10 karakter</i></small>
                </div>

                <button type="submit" class="btn btn-success">Daftar</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </form>
            @else
            {{-- Status pendaftaran --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        👋 Halo, <strong>{{ Auth::user()->name }}</strong>
                    </h5>
                    <p class="card-text">
                        Kamu sudah mendaftar <strong>UKM Paduan Suara</strong>.
                    </p>
                    <div class="d-flex align-items-center">
                        <span class="me-2">Status pendaftaran:</span>

                        @if ($registered->status == 'pending')
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                            ⏳ Menunggu Konfirmasi
                        </span>
                        @elseif ($registered->status == 'diterima')
                        <span class="badge bg-success px-3 py-2 rounded-pill">
                            🎉 Diterima
                        </span>
                        @elseif ($registered->status == 'ditolak')
                        <span class="badge bg-danger px-3 py-2 rounded-pill">
                            ❌ Ditolak
                        </span>
                        @elseif ($registered->status == 'dikeluarkan')
                        <span class="badge bg-dark px-3 py-2 rounded-pill">
                            🚪 Dikeluarkan
                        </span>
                        <p class="mt-2 text-muted">
                            Kamu pernah menjadi anggota, tapi sekarang dikeluarkan.
                            Silakan daftar ulang jika ingin bergabung kembali.
                        </p>
                        @endif
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection