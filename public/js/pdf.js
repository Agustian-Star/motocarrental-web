
function generatePDF() {
    // Menginisialisasi objek jsPDF
    const doc = new jsPDF();

    // Menambahkan konten halaman web ke PDF
    doc.html(document.body, {
        callback: function (doc) {
            // Menghasilkan nama file PDF
            const pdfName = 'converted_document.pdf';
            // Mengunduh file PDF
            doc.save(pdfName);
        }
    });
}

