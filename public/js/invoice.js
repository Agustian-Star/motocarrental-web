document.addEventListener('DOMContentLoaded', function() {
    // Ambil elemen-elemen yang dibutuhkan dari form
    var durasiSewaInput = document.getElementById('durasi_sewa');
    var pilihSupirInput = document.getElementById('pilih_supir');
    var hargaSewaInput = document.getElementById('harga_sewa');
    var totalHargaInput = document.getElementById('total_harga');

    // Fungsi untuk menghitung total harga
    function hitungTotalHarga() {
        var durasiSewa = durasiSewaInput.valueAsNumber;
        var hargaSewa = hargaSewaInput.valueAsNumber;
        var pilihSupir = pilihSupirInput.value;

        var totalHarga = durasiSewa * hargaSewa;

        // Jika memilih dengan supir, tambahkan biaya supir (misalnya 50000)
        if (pilihSupir === 'dengan_supir') {
            totalHarga += 100000; // Ubah nilai ini sesuai dengan biaya tambahan supir
        }

        // Format total harga dengan pemisah ribuan (opsional)
        var formattedTotalHarga = new Intl.NumberFormat('id-ID').format(totalHarga);

        // Masukkan hasil perhitungan ke dalam input total_harga
        totalHargaInput.value = formattedTotalHarga;
    }

    // Panggil fungsi hitungTotalHarga saat halaman dimuat atau nilai durasi_sewa berubah
    durasiSewaInput.addEventListener('input', hitungTotalHarga);
    pilihSupirInput.addEventListener('change', hitungTotalHarga);
    hargaSewaInput.addEventListener('input', hitungTotalHarga);

    // Panggil fungsi hitungTotalHarga untuk menginisialisasi nilai total saat halaman dimuat
    hitungTotalHarga();
});
