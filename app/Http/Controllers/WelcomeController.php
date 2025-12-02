<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Car\Car;
use App\Models\Motors\Motors;
use App\Models\Message\Message;

class WelcomeController extends Controller
{

    public function inputmobil(Car $car)
    {
        return view('user.input-mobil', compact('car'));
    }

    public function inputmotor(motors $motors)
    {
        return view('user.input-motor', compact('motors'));
    }

    public function index()
    {
        $cars = Car::latest()->get();
        $motors = Motors::latest()->get();
        return view('user.dashboard', compact('cars', 'motors'));
    }

    public function dashboard()
    {
        $cars = Car::latest()->get();
        return view('admin.dashboard');
    }
    public function welcome()
    {
        // Periksa peran pengguna
        if (Auth::check()) {
            if (Auth::user()->usertype === 'admin') {
                // Jika pengguna adalah admin, arahkan ke halaman admin.dashboard
                return redirect()->route('admin.dashboard');
            } else {
                // Jika pengguna bukan admin, arahkan ke halaman user.dashboard
                return redirect()->route('user.dashboard');
            }
        } else {
            // Jika pengguna belum login, arahkan ke halaman beranda
            return view('user.dashboard');
        }
    }

    public function contact()
    {
        return view('user.dashboard', ['section' => '#kontak']);
    }

    public function contactStore(Request $request)
    {
        // Validasi data
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'pesan' => 'required|string',
        ]);

        // Simpan data ke database
        Message::create($data);

        // Redirect dengan pesan sukses
        return redirect()->back()->with([
            'message' => 'Pesan berhasil dikirim',
            'alert-type' => 'success'
        ]);
    }

    public function someMethod()
    {
        return view('some.view', compact('data'));
    }

    public function handlePost(Request $request)
    {
        return redirect()->route('beranda');
    }
}
