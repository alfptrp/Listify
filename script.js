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
