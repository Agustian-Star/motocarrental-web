<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InvoiceMotor;
use App\Models\Motors\Motors;
use Barryvdh\DomPDF\Facade as PDF;

class InvoiceMotorController extends Controller
{
    public function create($motorId)
    {
        try {
            // Ambil data motor berdasarkan ID
            $motor = Motors::findOrFail($motorId);

            // Tampilkan halaman formulir untuk menyewa motor dengan data motor yang ditemukan
            return view('user.input-motor', compact('motor'));
        } catch (\Exception $e) {
            // Tangani jika motor tidak ditemukan
            return back()->withErrors('Motor tidak ditemukan.');
        }
    }

    public function store(Request $request)
    {
        // Validasi data dari formulir
        $validatedData = $request->validate([
            'motor' => 'required|exists:motors,id',
            'nama_lengkap' => 'required|string|max:255',
            'no_handphone' => 'required|string|max:20',
            'alamat_lengkap' => 'required|string|max:500',
            'durasi_sewa' => 'required|integer|min:1',
        ]);

        try {
            // Ambil data motor dari database
            $motor = Motors::find($request->motor);

            // Hitung total harga berdasarkan durasi dan harga sewa
            $hargaSewa = $motor->harga_sewa;
            $totalHarga = $hargaSewa * $request->durasi_sewa;

            // Simpan invoice ke database
            $invoice = new InvoiceMotor();
            $invoice->motor_id = $motor->id;
            $invoice->nama_lengkap = $request->nama_lengkap;
            $invoice->no_handphone = $request->no_handphone;
            $invoice->alamat_lengkap = $request->alamat_lengkap;
            $invoice->durasi_sewa = $request->durasi_sewa;
            $invoice->total_harga = $totalHarga;
            $invoice->save();

            // Berhasil membuat invoice, arahkan ke halaman invoice dengan data invoice_id
            return redirect()->route('invoice.motor', $invoice->id);
        } catch (\Exception $e) {
            // Tangani kesalahan saat menyimpan
            \Log::error('Error saving invoice: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan. Silakan coba lagi.',
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            // Ambil data invoice berdasarkan ID
            $invoice = InvoiceMotor::findOrFail($id);

            // Cek apakah permintaan adalah untuk output PDF
            if (request('output') == 'pdf') {
                // Load view 'user.invoice_pdf_motor' dengan data $invoice untuk PDF
                $pdf = PDF::loadView('user.invoice_pdf_motor', compact('invoice'));

                // Atur nama file untuk diunduh
                $filename = 'invoice_Motocar' . $invoice->id . '.pdf';

                // Mengirimkan PDF untuk diunduh
                return $pdf->download($filename);
            }
            // Tampilkan halaman detail invoice dengan data invoice yang ditemukan
            return view('user.invoicemotor', compact('invoice'));
        } catch (\Exception $e) {
            // Tangani jika invoice tidak ditemukan
            return back()->withErrors('Invoice tidak ditemukan.');
        }
    }
}
