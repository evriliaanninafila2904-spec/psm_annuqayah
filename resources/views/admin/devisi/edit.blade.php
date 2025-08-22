<!-- Modal Edit Devisi -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Devisi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-2">
                        <label for="edit_nama_devisi" class="form-label">Nama Devisi</label>
                        <input type="text" class="form-control" id="edit_nama_devisi" name="nama_devisi" required>
                    </div>
                    <div class="mb-2">
                        <label for="edit_deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3" required></textarea>
                    </div>
                    <div class="mb-2">
                        <label for="edit_periode" class="form-label">Periode</label>
                        <input type="text" class="form-control" id="edit_periode" name="periode" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on('click', '.btn-edit', function() {

        var id = $(this).data('id');
        console.log(id);
        $.get('/admin/devisi/' + id + '/edit', function(data) {
            $('#edit_id').val(data.id);
            $('#edit_nama_devisi').val(data.nama_devisi);
            $('#edit_deskripsi').val(data.deskripsi);
            $('#edit_priode').val(data.priode);
            $('#editForm').attr('action', '/admin/devisi/update/' + data.id);
        });
    });
</script>