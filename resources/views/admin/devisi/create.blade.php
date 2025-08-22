<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="tambahModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Divisi Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('devisi.store') }}" method="POST" id="devisiForm" novalidate>
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_devisi" class="form-label fw-semibold">Nama Divisi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_devisi" class="form-control form-control-lg" id="nama_devisi"
                            placeholder="Masukkan nama divisi" required
                            oninput="this.value = this.value.toUpperCase()">
                        <div class="invalid-feedback">Mohon isi nama divisi</div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control" id="deskripsi" rows="4"
                            placeholder="Masukkan deskripsi divisi" required></textarea>
                        <div class="invalid-feedback">Mohon isi deskripsi divisi</div>
                        <small class="text-muted">Minimal 20 karakter</small>
                    </div>

                    <div class="mb-3">
                        <label for="periode" class="form-label fw-semibold">Periode <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                            <input type="text" name="periode" class="form-control" id="periode"
                                placeholder="Contoh: 2024/2025" required
                                pattern="\d{4}/\d{4}">
                        </div>
                        <div class="invalid-feedback">Format periode harus YYYY/YYYY (contoh: 2024/2025)</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Tutup
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Divisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Client-side validation
    (function() {
        'use strict';
        const form = document.getElementById('devisiForm');

        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        }, false);
    })();

    // Optional: Input mask for periode field
    document.getElementById('periode').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 4) {
            value = value.substring(0, 4) + '/' + value.substring(4, 8);
        }
        e.target.value = value;
    });
</script>