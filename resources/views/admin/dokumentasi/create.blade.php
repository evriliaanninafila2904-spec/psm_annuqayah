<!-- <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Dokumentasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('dokumentasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label for="kegiatan_id" class="col-form-label">Kegiatan</label>
                        <select name="kegiatan_id" class="form-select" id="kegiatan_id" required>
                            <option value="">Pilih Kegiatan</option>
                            @foreach ($kegiatans as $kegiatan)
                                <option value="{{ $kegiatan->id }}">{{ $kegiatan->nama_kegiatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="file_dokumen" class="col-form-label">File Dokumentasi (JPG, PNG, PDF, dll)</label>
                        <input type="file" name="file_dokumen" class="form-control" id="file_dokumen" required>
                    </div>
                    <div class="mb-2">
                        <label for="keterangan" class="col-form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" id="keterangan" rows="3"></textarea>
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

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dokumentasi</title>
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

        .btn-primary {
            background: linear-gradient(to right, var(--primary-color), #2980b9);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #2980b9, var(--primary-color));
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
            display: none;
        }

        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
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
    </style>
</head>

<body>

    <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahModalLabel"><i class="fas fa-plus-circle"></i> Tambah Dokumentasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('dokumentasi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-field">
                            <label for="kegiatan_id" class="form-label required-field"><i class="fas fa-calendar-alt"></i>Kegiatan</label>
                            <select name="kegiatan_id" class="form-select" id="kegiatan_id" required>
                                <option value="">Pilih Kegiatan</option>
                                @foreach ($kegiatans as $kegiatan)
                                <option value="{{ $kegiatan->id }}">{{ $kegiatan->nama_kegiatan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-field">
                            <label for="file_dokumen" class="form-label required-field"><i class="fas fa-file-upload"></i>File Dokumentasi</label>
                            <div class="file-upload-container">
                                <label for="file_dokumen" class="file-upload-label">
                                    <i class="fas fa-cloud-upload-alt"></i> Pilih File (JPG, PNG, PDF, dll)
                                </label>
                                <input type="file" name="file_dokumen" class="file-input" id="file_dokumen" required accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <div class="file-info" id="fileInfo">Maksimal ukuran file: 5MB</div>
                                <div class="preview-container" id="previewContainer">
                                    <img src="" class="preview-image" id="previewImage" alt="Preview File">
                                </div>
                            </div>
                        </div>

                        <div class="form-field">
                            <label for="keterangan" class="form-label"><i class="fas fa-sticky-note"></i>Keterangan</label>
                            <textarea name="keterangan" class="form-control form-textarea" id="keterangan" rows="3" placeholder="Tambahkan keterangan tentang dokumentasi ini..."></textarea>
                            <div class="character-count"><span id="charCount">0</span>/250 karakter</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Tutup
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Menangani perubahan file input
            $('#file_dokumen').change(function() {
                const file = this.files[0];
                const fileInfo = $('#fileInfo');

                if (file) {
                    // Tampilkan nama file
                    fileInfo.html(`<i class="fas fa-file"></i> ${file.name} (${formatFileSize(file.size)})`);

                    // Preview gambar jika file adalah gambar
                    if (file.type.match('image.*')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            $('#previewImage').attr('src', e.target.result);
                            $('#previewContainer').show();
                        }
                        reader.readAsDataURL(file);
                    } else {
                        $('#previewContainer').hide();
                    }
                } else {
                    fileInfo.html('Maksimal ukuran file: 5MB');
                    $('#previewContainer').hide();
                }
            });

            // Menangani input keterangan dan hitung karakter
            $('#keterangan').on('input', function() {
                const maxLength = 250;
                const currentLength = $(this).val().length;
                const charCount = $('#charCount');

                charCount.text(currentLength);

                if (currentLength > maxLength) {
                    charCount.css('color', '#e74c3c');
                } else {
                    charCount.css('color', '#6c757d');
                }
            });


            // Fungsi untuk memformat ukuran file
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }
        });
    </script>

</body>

</html>