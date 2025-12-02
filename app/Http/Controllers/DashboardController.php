<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::all(); // Mengambil semua data dari tabel users sebagai contoh
        return view('user.dashboard', compact('users')); // Kirim data ke view dashboard
    }
    public function user()
    {
        // Pastikan pengguna sudah login
        if (Auth::check()) {
            // Dapatkan email pengguna yang saat ini masuk
            $userEmail = Auth::user()->email;

            // Kirim informasi email pengguna ke tampilan dashboard
            return view('user.dashboard', ['userEmail' => $userEmail]);
        } else {
            // Pengguna belum login, redirect atau beri respon sesuai kebutuhan
        }
    }
}
