document.addEventListener("DOMContentLoaded", function () {
    function calculateTotal() {
        const durasi = parseInt(document.getElementById("durasi_sewa").value) || 1;
        const pilihSupir = document.getElementById("pilih_supir").value;
        const hargaSewa = parseInt(document.getElementById("harga-sewa").textContent.replace(/\D/g, ""));
        const supirChargePerHari = 100000; // Biaya tambahan supir per hari

        let totalHarga = hargaSewa * durasi;

        if (pilihSupir === "dengan_supir") {
            totalHarga += supirChargePerHari * durasi;
        }

        document.getElementById("total_harga").value = `Rp.${totalHarga.toLocaleString('id-ID')}`;
    }

    function submitForm(event) {
        event.preventDefault();

        const formData = new FormData(document.getElementById("invoiceForm"));
        formData.append("_token", document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        fetch("{{ route('sewa.store') }}", {
            method: "POST",
            body: formData,
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const invoiceUrl = `{{ route('invoice.show', ':id') }}`.replace(':id', data.invoice_id);
                window.location.href = invoiceUrl;
            } else {
                alert('Gagal membuat invoice. Coba lagi.');
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert('Terjadi kesalahan. Coba lagi.');
        });
    }

    document.getElementById("durasi_sewa").addEventListener("input", calculateTotal);
    document.getElementById("pilih_supir").addEventListener("change", calculateTotal);
    document.getElementById("invoiceForm").addEventListener("submit", submitForm);

    calculateTotal(); // Hitung total harga saat halaman dimuat
});
