<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Car\Car;// Pastikan mengimpor model Message jika digunakan

class HomeController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function contact()
    {
        return view('user.dashboard', ['section' => '#kontak']);
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'namedepan' => 'required',
            'namabelakang' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'pesan' => 'required',
        ]);

       // Message::create($data);

        return redirect()->back()->with([
            'message' => 'Pesan berhasil dikirim',
            'alert-type' => 'success'
        ]);
    }
}
