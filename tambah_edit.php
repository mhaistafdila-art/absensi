<!-- Modal Form Tambah / Edit Data Siswa -->
<div class="modal" id="formModal">
    <div class="modal-content">
        <div class="modal-header">
            <span id="formModalTitle">Tambah Data Siswa</span>
            <button type="button" class="modal-close" onclick="closeModal('formModal')">&times;</button>
        </div>

        <form method="POST" action="index.php">
            <div class="modal-body">
                <input type="hidden" name="aksi" id="formAksi" value="tambah">
                <input type="hidden" name="id" id="formId" value="">

                <div class="form-group">
                    <label for="nis">NIS</label>
                    <input type="text" name="nis" id="nis" maxlength="20" required placeholder="Contoh: 2026001">
                </div>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" maxlength="100" required placeholder="Masukkan nama siswa">
                </div>

                <div class="form-group">
                    <label for="jk">Jenis Kelamin (JK)</label>
                    <select name="jk" id="jk" required>
                        <option value="L">Laki - Laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="telp">No Telepon</label>
                    <input type="text" name="telp" id="telp" maxlength="15" required placeholder="Contoh: 081234567890">
                </div>

                <div class="form-group">
                    <label for="kls">Kelas</label>
                    <input type="text" name="kls" id="kls" maxlength="20" placeholder="Contoh: XII RPL 1">
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="2" placeholder="Masukkan alamat siswa"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" onclick="closeModal('formModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
