<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Struktur</title>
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
        .form-select {
            border-radius: 8px;
            padding: 12px 15px;
            border: 2px solid #ddd;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }

        .input-group {
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .input-group-text {
            background-color: var(--primary-color);
            color: white;
            border: none;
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
    </style>
</head>

<body>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel"><i class="fas fa-edit"></i> Edit Struktur</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-field">
                            <label class="form-label required-field"><i class="fas fa-building"></i>Devisi</label>
                            <select name="devisi_id" class="form-select" id="edit_devisi_id" required>
                                @foreach ($devisi as $dev)
                                <option value="{{ $dev->id }}">{{ $dev->nama_devisi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label class="form-label required-field"><i class="fas fa-user-tag"></i>Status</label>
                            <select name="status" class="form-select" id="edit_status" required>
                                <option value="Ketua">Ketua</option>
                                <option value="Anggota">Anggota</option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label class="form-label"><i class="fas fa-image"></i>Gambar</label>
                            <div class="file-upload-container">
                                <label for="gambarUpload" class="file-upload-label">
                                    <i class="fas fa-upload"></i> Pilih File Gambar
                                </label>
                                <input type="file" class="form-control d-none" id="gambarUpload" name="gambar" accept="image/*">
                                <div class="preview-container" id="previewContainer">
                                    <img src="" class="preview-image" id="previewImage" alt="Preview Gambar">
                                    <p class="mt-2 text-muted">Preview gambar</p>
                                </div>
                            </div>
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
        $(document).ready(function() {
            // Script untuk menangani preview gambar
            $('#gambarUpload').change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#previewImage').attr('src', e.target.result);
                        $('#previewContainer').show();
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Script untuk menangani klik tombol edit
            $(document).on('click', '.btn-action', function() {
                var id = $(this).data('id');
                $.get('/admin/struktur/' + id + '/edit', function(data) {
                    $('#edit_id').val(data.id);
                    $('#edit_nama').val(data.nama);
                    $('#edit_devisi_id').val(data.devisi_id);
                    $('#edit_status').val(data.status);
                    $('#editForm').attr('action', '/admin/struktur/update/' + data.id);

                    // Jika ada gambar sebelumnya, tampilkan preview
                    if (data.gambar) {
                        $('#previewImage').attr('src', '/storage/' + data.gambar);
                        $('#previewContainer').show();
                    }
                });
            });

            // Validasi form sebelum submit
            $('#editForm').on('submit', function(e) {
                let isValid = true;

                // Validasi devisi
                if (!$('#edit_devisi_id').val()) {
                    $('#edit_devisi_id').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('#edit_devisi_id').removeClass('is-invalid');
                }

                // Validasi status
                if (!$('#edit_status').val()) {
                    $('#edit_status').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('#edit_status').removeClass('is-invalid');
                }

                if (!isValid) {
                    e.preventDefault();
                    // Scroll ke field yang error
                    $('.is-invalid').first().focus();
                }
            });
        });
    </script>

</body>

</html>