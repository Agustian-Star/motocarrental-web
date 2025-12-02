// Fungsi untuk menghitung total harga berdasarkan harga sewa dan durasi sewa
function hitungTotalHarga() {
    // Ambil nilai harga sewa dan durasi sewa dari elemen HTML
    var hargaSewa = parseFloat(document.getElementById('harga_sewa').value);
    var durasiSewa = parseInt(document.getElementById('durasi_sewa').value);

    // Validasi bahwa harga sewa adalah angka yang valid
    if (isNaN(hargaSewa) || hargaSewa <= 0) {
        alert('Harga sewa tidak valid.');
        return;
    }

    // Validasi bahwa durasi sewa adalah angka yang valid
    if (isNaN(durasiSewa) || durasiSewa <= 0) {
        alert('Durasi sewa tidak valid.');
        return;
    }

    // Hitung total harga
    var totalHarga = hargaSewa * durasiSewa;

    // Masukkan total harga ke dalam input dengan id total_harga
    document.getElementById('total_harga').value = formatRupiah(totalHarga);
}

// Fungsi untuk memformat angka menjadi format Rupiah
function formatRupiah(angka) {
    return angka.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });
}

// Panggil fungsi hitungTotalHarga saat nilai harga_sewa atau durasi_sewa berubah
document.addEventListener('DOMContentLoaded', function() {
    var hargaSewaInput = document.getElementById('harga_sewa');
    var durasiSewaInput = document.getElementById('durasi_sewa');
    var totalHargaInput = document.getElementById('total_harga');

    if (hargaSewaInput && durasiSewaInput && totalHargaInput) {
        hargaSewaInput.addEventListener('input', hitungTotalHarga);
        durasiSewaInput.addEventListener('input', hitungTotalHarga);

        // Panggil fungsi hitungTotalHarga saat halaman dimuat untuk menginisialisasi nilai
        hitungTotalHarga();
    } else {
        console.error('Elemen tidak ditemukan.');
    }
});
