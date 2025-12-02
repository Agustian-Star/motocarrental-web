<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Car\Car;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function create($carId)
    {
        try {
            // Ambil data mobil berdasarkan ID
            $car = Car::findOrFail($carId);

            // Tampilkan halaman formulir untuk menyewa mobil dengan data mobil yang ditemukan
            return view('user.input-mobil', compact('car'));
        } catch (\Exception $e) {
            // Tangani jika mobil tidak ditemukan
            return back()->withErrors('Mobil tidak ditemukan.');
        }
    }

    public function store(Request $request)
{
    // Validasi data dari formulir
    $validatedData = $request->validate([
        'car' => 'required|exists:cars,id',
        'nama_lengkap' => 'required|string|max:255',
        'no_handphone' => 'required|string|max:20',
        'alamat_lengkap' => 'required|string|max:500',
        'pilih_supir' => 'required|in:tanpa_supir,dengan_supir',
        'durasi_sewa' => 'required|integer|min:1',
        'harga_sewa' => 'required|numeric|min:0',
    ]);

    try {
        // Ambil data mobil dari database
        $car = Car::findOrFail($request->car);

        // Hitung total harga berdasarkan durasi, harga sewa, dan pilihan supir
        $hargaSewa = $request->harga_sewa;
        $supirChargePerHari = 100000;
        $totalHarga = $hargaSewa * $request->durasi_sewa;
        if ($request->pilih_supir === 'dengan_supir') {
            $totalHarga += $supirChargePerHari * $request->durasi_sewa;
        }

        // Simpan invoice ke database
        $invoice = new Invoice();
        $invoice->car_id = $car->id;
        $invoice->nama_lengkap = $request->nama_lengkap;
        $invoice->no_handphone = $request->no_handphone;
        $invoice->alamat_lengkap = $request->alamat_lengkap;
        $invoice->pilih_supir = $request->pilih_supir;
        $invoice->durasi_sewa = $request->durasi_sewa;
        $invoice->total_harga = $totalHarga;
        $invoice->save();

        // Berhasil membuat invoice, arahkan ke halaman invoice dengan data invoice_id
        return redirect()->route('invoice.show', ['id' => $invoice->id]);

    } catch (\Exception $e) {
        // Tangani kesalahan jika terjadi
        return back()->withErrors('Terjadi kesalahan saat menyimpan. Silakan coba lagi.');
    }
}

    public function show($id)
    {
        try {
            // Ambil data invoice berdasarkan ID
            $invoice = Invoice::findOrFail($id);

            // Cek apakah permintaan adalah untuk output PDF
            if (request('output') == 'pdf') {
                // Load view 'user.invoice_pdf' dengan data $invoice untuk PDF
                $pdf = PDF::loadView('user.invoice_pdf_car', compact('invoice'));

                // Atur nama file untuk diunduh
                $filename = 'invoice_Motocar' . $invoice->id . '.pdf';

                // Mengirimkan PDF untuk diunduh
                return $pdf->download($filename);
            }
            // Tampilkan halaman detail invoice dengan data invoice yang ditemukan
            return view('user.invoice', compact('invoice'));
        } catch (\Exception $e) {
            // Tangani jika invoice tidak ditemukan
            return back()->withErrors('Invoice tidak ditemukan.');
        }
    }
}
