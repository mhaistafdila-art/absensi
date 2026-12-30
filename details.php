<!-- Modal Detail Data Siswa -->
<div class="modal" id="detailModal">
    <div class="modal-content">
        <div class="modal-header">
            <span>Detail Data Siswa</span>
            <button type="button" class="modal-close" onclick="closeModal('detailModal')">&times;</button>
        </div>

        <div class="modal-body">
            <p class="detail-item"><strong>NIS:</strong> <span id="detailNis">-</span></p>
            <p class="detail-item"><strong>Nama:</strong> <span id="detailNama">-</span></p>
            <p class="detail-item"><strong>Jenis Kelamin:</strong> <span id="detailJk">-</span></p>
            <p class="detail-item"><strong>No Telepon:</strong> <span id="detailTelp">-</span></p>
            <p class="detail-item"><strong>Kelas:</strong> <span id="detailKls">-</span></p>
            <p class="detail-item"><strong>Alamat:</strong> <span id="detailAlamat">-</span></p>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="closeModal('detailModal')">Tutup</button>
        </div>
    </div>
</div>
