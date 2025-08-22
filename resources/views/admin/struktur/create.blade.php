<!-- <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('struktur.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahModalLabel">Tambah Struktur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label for="nama" class="form-label">Nama</label>
                        <select name="nama" class="form-select" required>
                            <option value="">Pilih Mahasiswa</option>
                            @foreach ($anggota as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="devisi_id" class="form-label">Devisi</label>
                        <select name="devisi_id" class="form-select" required>
                            <option value="">Pilih Devisi</option>
                            @foreach ($devisi as $dev)
                            <option value="{{ $dev->id }}">{{ $dev->nama_devisi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="">Pilih Status</option>
                            <option value="Ketua">Ketua</option>
                            <option value="Anggota">Anggota</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="gambar" class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="gambar" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div> -->

<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('struktur.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="tambahModalLabel">
                        <i class="fas fa-users me-2"></i>Tambah Anggota Struktur
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">
                                    <i class="fas fa-user me-1 text-primary"></i>Nama Mahasiswa
                                </label>
                                <select name="user_id" class="form-select form-select-lg" required>
                                    <option value="">-- Pilih Mahasiswa --</option>
                                    @foreach ($anggota as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Pilih nama mahasiswa dari daftar anggota</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="devisi_id" class="form-label fw-semibold">
                                    <i class="fas fa-layer-group me-1 text-primary"></i>Divisi
                                </label>
                                <select name="devisi_id" class="form-select form-select-lg" required>
                                    <option value="">-- Pilih Divisi --</option>
                                    @foreach ($devisi as $dev)
                                    <option value="{{ $dev->id }}">{{ $dev->nama_devisi }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Pilih divisi organisasi</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">
                                    <i class="fas fa-user-tie me-1 text-primary"></i>Jabatan
                                </label>
                                <select name="status" class="form-select form-select-lg" required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    <option value="Ketua">Ketua</option>
                                    <option value="Anggota">Anggota</option>
                                </select>
                                <div class="form-text">Pilih jabatan dalam struktur</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gambar" class="form-label fw-semibold">
                                    <i class="fas fa-image me-1 text-primary"></i>Foto Profil
                                </label>
                                <input type="file" class="form-control form-control-lg" name="gambar" accept="image/*" required>
                                <div class="form-text">Format: JPG, PNG, JPEG. Maks: 2MB</div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-3">
                        <div class="d-flex">
                            <i class="fas fa-info-circle me-2 mt-1"></i>
                            <div>
                                <small>
                                    Pastikan data yang dimasukkan sudah benar. Foto yang diupload akan ditampilkan
                                    di halaman struktur organisasi.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        border-radius: 12px 12px 0 0;
        padding: 1.2rem 1.5rem;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        border-radius: 0 0 12px 12px;
        padding: 1rem 1.5rem;
    }

    .form-select-lg,
    .form-control-lg {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .form-select-lg:focus,
    .form-control-lg:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
    }

    .form-label {
        margin-bottom: 0.5rem;
        color: #374151;
        font-size: 0.9rem;
    }

    .form-text {
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    .alert-info {
        border-radius: 8px;
        border: 1px solid #bae6fd;
        background-color: #f0f9ff;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Preview image sebelum upload
        const gambarInput = document.querySelector('input[name="gambar"]');
        if (gambarInput) {
            gambarInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const maxSize = 2 * 1024 * 1024; // 2MB
                    if (file.size > maxSize) {
                        alert('Ukuran file terlalu besar. Maksimal 2MB');
                        e.target.value = '';
                        return;
                    }

                    if (!file.type.match('image.*')) {
                        alert('Hanya file gambar yang diizinkan');
                        e.target.value = '';
                        return;
                    }
                }
            });
        }

        // Tambahkan efek hover pada form elements
        const formSelects = document.querySelectorAll('.form-select');
        formSelects.forEach(select => {
            select.addEventListener('mouseenter', function() {
                this.style.borderColor = '#c7d2fe';
            });
            select.addEventListener('mouseleave', function() {
                if (!this.matches(':focus')) {
                    this.style.borderColor = '#e9ecef';
                }
            });
        });
    });
</script>