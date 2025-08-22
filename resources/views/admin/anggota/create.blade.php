<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('admin/anggota/store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label for="user_id" class="form-label">Nama User</label>
                        <select name="user_id" id="user_id" class="form-select" required>
                            <option value="">Pilih User</option>
                            @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" name="nim" id="nim" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <input type="text" name="jurusan" id="jurusan" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label for="angkatan" class="form-label">Angkatan</label>
                        <input type="text" name="angkatan" id="angkatan" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label for="posisi_suara" class="form-label">Posisi Suara</label>
                        <select name="posisi_suara" id="posisi_suara" class="form-select" required>
                            <option value="">Pilih Posisi Suara</option>
                            <option value="Sopran">Sopran</option>
                            <option value="Alto">Alto</option>
                            <option value="Tenor">Tenor</option>
                            <option value="Bass">Bass</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>