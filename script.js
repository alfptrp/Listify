// Konfirmasi sebelum menghapus tugas.
document.querySelectorAll('.form-hapus').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!confirm('Yakin ingin menghapus tugas ini?')) {
            event.preventDefault();
        }
    });
});

// Cek sederhana: field wajib tidak boleh hanya berisi spasi.
document.getElementById('form-tugas').addEventListener('submit', function (event) {
    const inputs = this.querySelectorAll('input[required]');
    for (const input of inputs) {
        if (input.value.trim() === '') {
            alert('Judul, mata kuliah, dan tenggat wajib diisi.');
            event.preventDefault();
            return;
        }
    }
});

// Validasi rentang tanggal pada filter agar "Dari tanggal" tidak melebihi "Sampai tanggal".
const formFilter = document.getElementById('form-filter');
if (formFilter) {
    formFilter.addEventListener('submit', function (event) {
        const dari = this.querySelector('input[name="tenggat_dari"]').value;
        const sampai = this.querySelector('input[name="tenggat_sampai"]').value;
        if (dari !== '' && sampai !== '' && dari > sampai) {
            alert('Tanggal awal tidak boleh lebih besar dari tanggal akhir.');
            event.preventDefault();
        }
    });
}
