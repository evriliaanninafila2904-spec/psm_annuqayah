<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokumentasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #f39c12;
            --light-color: #ecf0f1;
            --success-color: #27ae60;
        }

        .modal-content {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: none;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--secondary-color), #1a2530);
            color: white;
            padding: 15px 20px;
            border-bottom: 3px solid var(--accent-color);
        }

        .modal-title {
            font-weight: 600;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-title i {
            color: var(--accent-color);
        }

        .modal-body {
            padding: 25px;
            background-color: #f8f9fa;
        }

        .modal-footer {
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
            padding: 15px 25px;
        }

        .form-label {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: var(--primary-color);
            font-size: 0.9rem;
        }

        .form-control,
        .form-select,
        .form-textarea {
            border-radius: 8px;
            padding: 12px 15px;
            border: 2px solid #ddd;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }

        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn-warning {
            background: linear-gradient(to right, var(--accent-color), #e67e22);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-warning:hover {
            background: linear-gradient(to right, #e67e22, var(--accent-color));
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-secondary {
            background: linear-gradient(to right, #6c757d, #5a6268);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            background: linear-gradient(to right, #5a6268, #6c757d);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .file-upload-container {
            position: relative;
        }

        .file-upload-label {
            display: block;
            padding: 12px;
            background-color: white;
            border: 2px dashed #ddd;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-upload-label:hover {
            border-color: var(--primary-color);
            background-color: #f8f9fa;
        }

        .file-upload-label i {
            color: var(--primary-color);
            margin-right: 8px;
        }

        .file-input {
            display: none;
        }

        .file-info {
            margin-top: 10px;
            font-size: 0.9rem;
            color: #6c757d;
            text-align: center;
        }

        .preview-container {
            margin-top: 15px;
            text-align: center;
        }

        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .current-file {
            background-color: #e8f4fc;
            padding: 10px 15px;
            border-radius: 8px;
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .current-file i {
            color: var(--primary-color);
        }

        .form-field {
            margin-bottom: 20px;
            background-color: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .required-field::after {
            content: " *";
            color: #e74c3c;
        }

        .character-count {
            font-size: 0.8rem;
            color: #6c757d;
            text-align: right;
            margin-top: 5px;
        }

        .file-preview-section {
            display: none;
        }

        .is-invalid {
            border-color: #e74c3c !important;
        }

        .invalid-feedback {
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
</head>

<body>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- Hapus action dari form dan biarkan kosong, akan di-set via JavaScript -->
                <form id="editForm" method="POST" enctype="multipart/form-data" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel"><i class="fas fa-edit"></i> Edit Dokumentasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">

                        <div class="form-field">
                            <label for="edit_kegiatan_id" class="form-label required-field"><i class="fas fa-calendar-alt"></i>Kegiatan</label>
                            <select name="kegiatan_id" class="form-select" id="edit_kegiatan_id" required>
                                <option value="">Pilih Kegiatan</option>
                                @foreach ($kegiatans as $kegiatan)
                                <option value="{{ $kegiatan->id }}">{{ $kegiatan->nama_kegiatan }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Harap pilih kegiatan</div>
                        </div>

                        <div class="form-field">
                            <label class="form-label"><i class="fas fa-file"></i>File Saat Ini</label>
                            <div class="current-file" id="currentFileContainer">
                                <i class="fas fa-file"></i>
                                <span id="currentFileName">Tidak ada file</span>
                            </div>
                        </div>

                        <div class="form-field">
                            <label for="edit_file_dokumen" class="form-label"><i class="fas fa-file-upload"></i>File Baru (Kosongkan jika tidak diubah)</label>
                            <div class="file-upload-container">
                                <label for="edit_file_dokumen" class="file-upload-label">
                                    <i class="fas fa-cloud-upload-alt"></i> Pilih File Baru (JPG, PNG, PDF, dll)
                                </label>
                                <input type="file" class="file-input" id="edit_file_dokumen" name="file_dokumen" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <div class="file-info" id="editFileInfo">Maksimal ukuran file: 5MB</div>
                            </div>

                            <div class="file-preview-section" id="editPreviewSection">
                                <div class="preview-container">
                                    <img src="" class="preview-image" id="editPreviewImage" alt="Preview File">
                                    <p class="mt-2 text-muted">Preview file baru</p>
                                </div>
                            </div>
                            <div class="invalid-feedback" id="fileError"></div>
                        </div>

                        <div class="form-field">
                            <label for="edit_keterangan" class="form-label"><i class="fas fa-sticky-note"></i>Keterangan</label>
                            <textarea class="form-control form-textarea" id="edit_keterangan" name="keterangan" rows="3" placeholder="Tambahkan keterangan tentang dokumentasi ini..."></textarea>
                            <div class="character-count"><span id="editCharCount">0</span>/250 karakter</div>
                            <div class="invalid-feedback">Maksimal 250 karakter</div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-sync-alt"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fungsi untuk mendapatkan icon berdasarkan tipe file
        function getFileIcon(filename) {
            if (!filename) return 'fa-file';

            const extension = filename.split('.').pop().toLowerCase();
            if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(extension)) {
                return 'fa-file-image';
            } else if (['pdf'].includes(extension)) {
                return 'fa-file-pdf';
            } else if (['doc', 'docx'].includes(extension)) {
                return 'fa-file-word';
            } else if (['xls', 'xlsx'].includes(extension)) {
                return 'fa-file-excel';
            } else if (['zip', 'rar', '7z'].includes(extension)) {
                return 'fa-file-archive';
            } else {
                return 'fa-file';
            }
        }

        // Fungsi untuk memformat ukuran file
        function formatFileSize(bytes) {
            if (!bytes || bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        $(document).ready(function() {
            // Menangani perubahan file input
            $('#edit_file_dokumen').change(function() {
                const file = this.files[0];
                const fileInfo = $('#editFileInfo');
                const previewSection = $('#editPreviewSection');
                const fileError = $('#fileError');

                fileError.hide();

                if (file) {
                    // Validasi ukuran file (2MB sesuai controller)
                    if (file.size > 2 * 1024 * 1024) {
                        fileInfo.html('<span style="color: #e74c3c;">File terlalu besar! Maksimal 2MB</span>');
                        $(this).addClass('is-invalid');
                        fileError.text('File terlalu besar. Maksimal 2MB').show();
                        return;
                    }

                    // Validasi tipe file (sesuai controller)
                    const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
                    if (!validTypes.includes(file.type)) {
                        fileInfo.html('<span style="color: #e74c3c;">Format file tidak didukung!</span>');
                        $(this).addClass('is-invalid');
                        fileError.text('Hanya file JPG, JPEG, PNG, dan PDF yang diperbolehkan').show();
                        return;
                    }

                    // Tampilkan nama file
                    fileInfo.html(`<i class="fas ${getFileIcon(file.name)}"></i> ${file.name} (${formatFileSize(file.size)})`);
                    $(this).removeClass('is-invalid');
                    fileError.hide();

                    // Preview gambar jika file adalah gambar
                    if (file.type.match('image.*')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            $('#editPreviewImage').attr('src', e.target.result);
                            previewSection.show();
                        }
                        reader.readAsDataURL(file);
                    } else {
                        previewSection.hide();
                    }
                } else {
                    fileInfo.html('Maksimal ukuran file: 2MB (JPG, JPEG, PNG, PDF)');
                    previewSection.hide();
                    $(this).removeClass('is-invalid');
                    fileError.hide();
                }
            });

            // Menangani input keterangan dan hitung karakter
            $('#edit_keterangan').on('input', function() {
                const maxLength = 255;
                const currentLength = $(this).val().length;
                const charCount = $('#editCharCount');

                charCount.text(currentLength);

                if (currentLength > maxLength) {
                    charCount.css('color', '#e74c3c');
                    $(this).addClass('is-invalid');
                } else {
                    charCount.css('color', '#6c757d');
                    $(this).removeClass('is-invalid');
                }
            });

            // Validasi form sebelum submit
            $('#editForm').on('submit', function(e) {
                let isValid = true;

                // Validasi kegiatan
                if (!$('#edit_kegiatan_id').val()) {
                    $('#edit_kegiatan_id').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('#edit_kegiatan_id').removeClass('is-invalid');
                }

                // Validasi ukuran file
                const file = $('#edit_file_dokumen')[0].files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        $('#editFileInfo').html('<span style="color: #e74c3c;">File terlalu besar! Maksimal 2MB</span>');
                        $('#edit_file_dokumen').addClass('is-invalid');
                        $('#fileError').text('File terlalu besar. Maksimal 2MB').show();
                        isValid = false;
                    }

                    // Validasi tipe file
                    const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
                    if (!validTypes.includes(file.type)) {
                        $('#editFileInfo').html('<span style="color: #e74c3c;">Format file tidak didukung!</span>');
                        $('#edit_file_dokumen').addClass('is-invalid');
                        $('#fileError').text('Hanya file JPG, JPEG, PNG, dan PDF yang diperbolehkan').show();
                        isValid = false;
                    }
                }

                // Validasi panjang keterangan
                if ($('#edit_keterangan').val().length > 255) {
                    $('#edit_keterangan').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('#edit_keterangan').removeClass('is-invalid');
                }

                if (!isValid) {
                    e.preventDefault();
                    // Scroll ke field yang error
                    $('.is-invalid').first().focus();
                }
            });
        });

        // Script untuk menangani klik tombol edit
        $(document).on('click', '.btn-action', function() {
            var id = $(this).data('id');

            $.get('/admin/dokumentasi/' + id + '/edit', function(data) {
                $('#edit_id').val(data.id);
                $('#edit_kegiatan_id').val(data.kegiatan_id);
                $('#edit_keterangan').val(data.keterangan);

                // Tampilkan file saat ini
                if (data.file_dokumen) {
                    const filename = data.file_dokumen.split('/').pop();
                    const fileIcon = getFileIcon(filename);
                    $('#currentFileName').html(`<strong>${filename}</strong>`);
                    $('#currentFileContainer').find('i').removeClass().addClass(`fas ${fileIcon}`);

                    // Tambahkan link untuk melihat file
                    $('#currentFileName').html(`<strong>${filename}</strong> <a href="/storage/${data.file_dokumen}" target="_blank" class="btn btn-sm btn-outline-primary ms-2"><i class="fas fa-eye"></i> Lihat</a>`);
                } else {
                    $('#currentFileName').text('Tidak ada file');
                    $('#currentFileContainer').find('i').removeClass().addClass('fas fa-file');
                }

                // Set form action sesuai dengan ID dokumentasi menggunakan route name
                $('#editForm').attr('action', '/admin/dokumentasi/update/' + data.id);

                // Reset karakter count
                $('#editCharCount').text(data.keterangan ? data.keterangan.length : 0);

                // Reset validasi
                $('.is-invalid').removeClass('is-invalid');
                $('#fileError').hide();

                // Reset info file
                $('#editFileInfo').html('Maksimal ukuran file: 2MB (JPG, JPEG, PNG, PDF)');
                $('#editPreviewSection').hide();
                $('#edit_file_dokumen').val('');
            }).fail(function(xhr, status, error) {
                console.error('Error loading data:', error);
                alert('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
            });
        });
    </script>

</body>

</html>