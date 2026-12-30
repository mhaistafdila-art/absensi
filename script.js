'use strict';

// Peta label jenis kelamin sesuai kode di database
const JK_LABELS = {
    L: 'Laki - Laki',
    P: 'Perempuan',
};

// Helper singkat untuk mengambil elemen berdasarkan ID
function getEl(id) {
    return document.getElementById(id);
}

// Helper untuk mengisi textContent dengan fallback aman
function setText(id, value) {
    const el = getEl(id);
    if (el) {
        el.textContent = value && value.trim() !== '' ? value : '-';
    }
}

// Mengubah kode jenis kelamin dari database (L / P) menjadi teks lengkap
function formatJk(kodeJk) {
    return JK_LABELS[kodeJk] || '-';
}

// Mengisi seluruh field form tambah / edit siswa
function fillStudentForm(data) {
    const fields = {
        formAksi: data.aksi || 'tambah',
        formId: data.id || '',
        nis: data.nis || '',
        nama: data.nama || '',
        jk: data.jk === 'P' ? 'P' : 'L',
        telp: data.telp || '',
        kls: data.kls || '',
        alamat: data.alamat || '',
    };

    Object.entries(fields).forEach(function ([id, value]) {
        const el = getEl(id);
        if (el) {
            el.value = value;
        }
    });
}

// Membuka modal berdasarkan ID dan opsional fokus ke elemen tertentu
function openModal(modalId, focusId) {
    const modal = getEl(modalId);
    if (!modal) {
        return;
    }

    modal.classList.add('show');

    if (focusId) {
        const target = getEl(focusId);
        if (target) {
            target.focus();
        }
    }
}

// Menutup modal berdasarkan ID
function closeModal(modalId) {
    const modal = getEl(modalId);
    if (!modal) {
        return;
    }

    modal.classList.remove('show');
}

// Menutup semua modal yang sedang terbuka
function closeAllModals() {
    document.querySelectorAll('.modal.show').forEach(function (modal) {
        modal.classList.remove('show');
    });
}

// Konfirmasi sebelum menghapus data siswa
function confirmDelete(link) {
    const namaSiswa = link && link.dataset.nama ? link.dataset.nama : 'siswa ini';
    return window.confirm('Yakin ingin menghapus data ' + namaSiswa + '?');
}

// Membuka modal dalam mode tambah data (mengosongkan form)
function openAddModal() {
    setText('formModalTitle', 'Tambah Data Siswa');
    fillStudentForm({ aksi: 'tambah' });

    const submitBtn = document.querySelector('#formModal button[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Simpan';
    }

    openModal('formModal', 'nis');
}

// Membuka modal dalam mode edit data (mengisi form dari atribut data-*)
function openEditModal(button) {
    if (!button) {
        return;
    }

    setText('formModalTitle', 'Edit Data Siswa');
    fillStudentForm({
        aksi: 'edit',
        id: button.dataset.id,
        nis: button.dataset.nis,
        nama: button.dataset.nama,
        jk: button.dataset.jk,
        telp: button.dataset.telp,
        kls: button.dataset.kls,
        alamat: button.dataset.alamat,
    });

    const submitBtn = document.querySelector('#formModal button[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Simpan';
    }

    openModal('formModal', 'nis');
}

// Membuka modal detail data siswa
function openDetailModal(button) {
    if (!button) {
        return;
    }

    setText('detailNis', button.dataset.nis);
    setText('detailNama', button.dataset.nama);
    setText('detailJk', formatJk(button.dataset.jk));
    setText('detailTelp', button.dataset.telp);
    setText('detailKls', button.dataset.kls);
    setText('detailAlamat', button.dataset.alamat);

    openModal('detailModal');
}

// Menghilangkan notifikasi alert secara halus
function dismissAlert(alertEl) {
    if (!alertEl) {
        return;
    }

    alertEl.style.transition = 'opacity 0.3s ease';
    alertEl.style.opacity = '0';
    window.setTimeout(function () {
        alertEl.remove();
    }, 300);
}

// Inisialisasi interaksi tambahan saat halaman selesai dimuat
function initApp() {
    // 1. Tutup modal saat klik area gelap (backdrop) di luar kotak modal
    document.querySelectorAll('.modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.classList.remove('show');
            }
        });
    });

    // 2. Tutup modal saat menekan tombol Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAllModals();
        }
    });

    // 3. Validasi spasi kosong dan cegah klik ganda pada tombol Simpan
    const studentForm = document.querySelector('#formModal form');
    if (studentForm) {
        studentForm.addEventListener('submit', function (event) {
            const requiredIds = ['nis', 'nama', 'telp'];
            for (const id of requiredIds) {
                const input = getEl(id);
                if (input && input.value.trim() === '') {
                    event.preventDefault();
                    input.focus();
                    window.alert('NIS, Nama, dan No Telepon wajib diisi.');
                    return;
                }
            }

            // Rapikan spasi di awal/akhir sebelum dikirim
            ['nis', 'nama', 'telp', 'kls', 'alamat'].forEach(function (id) {
                const input = getEl(id);
                if (input) {
                    input.value = input.value.trim();
                }
            });

            const submitBtn = studentForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Menyimpan...';
            }
        });
    }

    // 4. Batasi input nomor telepon agar hanya berisi angka dan karakter umum telepon
    const telpInput = getEl('telp');
    if (telpInput) {
        telpInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9+\-\s]/g, '');
        });
    }

    // 5. Klik alert untuk menutup; auto-hide khusus alert sukses setelah 4 detik
    document.querySelectorAll('.alert').forEach(function (alertEl) {
        alertEl.style.cursor = 'pointer';
        alertEl.title = 'Klik untuk menutup';
        alertEl.addEventListener('click', function () {
            dismissAlert(alertEl);
        });

        if (alertEl.classList.contains('alert-success')) {
            window.setTimeout(function () {
                dismissAlert(alertEl);
            }, 4000);
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}
