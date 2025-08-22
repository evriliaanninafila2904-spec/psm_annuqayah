<!-- Delete Confirmation Modal -->
<div class="modal fade" id="hapusModal" tabindex="-1" aria-labelledby="hapusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="hapusModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Hapus Divisi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Peringatan!</strong> Data yang dihapus tidak dapat dikembalikan.
                    </div>
                    <p class="mb-0">Apakah Anda yakin ingin menghapus divisi ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-delete btn-danger">
                        <i class="fas fa-trash-alt me-1"></i> Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Function to handle delete confirmation
    function confirmDelete(id) {
        // Set the form action URL
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/admin/devisi/${id}`;

        // Show the modal
        const modal = new bootstrap.Modal(document.getElementById('hapusModal'));
        modal.show();
    }

    // Event delegation for delete buttons (if using dynamic content)
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-delete')) {
            const id = e.target.closest('.btn-delete').getAttribute('data-id');
            confirmDelete(id);
        }
    });
</script>