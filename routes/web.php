<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\MotorsController;
use App\Http\Controllers\Admin\MesssageController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\InvoiceMotorController;


Route::get('/admin/orders', [OrderController::class, 'index'])->name('orders.index');

// Untuk menampilkan invoice berdasarkan ID
// routes/web.php
Route::get('/sewa/{id}', [InvoiceController::class, 'create'])->name('sewa.create');
Route::get('/invoice/mobil/{id}', [InvoiceController::class, 'show'])->name('invoice.show');
Route::post('/invoice/mobil/store', [InvoiceController::class, 'store'])->name('invoice.store');

Route::get('/invoice/motor/create/{id}', [InvoiceMotorController::class, 'create'])->name('invoice.motor.create');
Route::get('/invoice/motor/{id}', [InvoiceMotorController::class, 'show'])->name('invoice.motor');
Route::post('/invoice/motor/store', [InvoiceMotorController::class, 'store'])->name('invoice.motor.store');

// Rute untuk daftar mobil
Route::get('/admin/cars', [CarController::class, 'index'])->name('admin.cars.index');
Route::get('admin/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index']);
Route::resource('admin/cars', \App\Http\Controllers\Admin\CarController::class);
Route::get('admin/cars', [CarController::class, 'index'])->name('admin.cars.index');
Route::get('admin/cars/create', [\App\Http\Controllers\Admin\CarController::class, 'create'])->name('admin.cars.create');
Route::post('admin/cars', [CarController::class, 'store'])->name('admin.cars.store');
Route::get('admin/cars/{id}/edit', [CarController::class, 'edit'])->name('admin.cars.edit');
Route::put('admin/cars/update-image/{id}', [\App\http\Controllers\Admin\CarController::class, 'updateimage'])->name('admin.cars.updateImage');
Route::put('admin/cars/update-data/{id}', [\App\http\Controllers\Admin\CarController::class, 'updateData'])->name('admin.cars.updateData');
Route::get('inputmobil/{car:slug}', [WelcomeController::class, 'inputmobil'])
    ->name('inputmobil')
    ->middleware('auth');
Route::get('inputmotor/{motors:slug}', [\App\Http\Controllers\WelcomeController::class, 'inputmotor'])
    ->name('inputmotor')
    ->middleware('auth');

Route::get('contact', [\App\Http\Controllers\WelcomeController::class,'contact'])->name('contact');
Route::post('contact', [\App\Http\Controllers\WelcomeController::class,'contactStore'])->name('contact.store');


// Rute untuk menampilkan halaman daftar motors
Route::get('admin/motors', [MotorsController::class, 'index'])->name('admin.motors.index');

// Rute untuk menampilkan halaman form tambah motor
Route::get('admin/motors/create', [MotorsController::class, 'create'])->name('admin.motors.create');

// Rute untuk menyimpan motor baru ke database
Route::post('admin/motors/store', [MotorsController::class, 'store'])->name('admin.motors.store');

// Rute untuk menampilkan halaman edit motor
Route::get('admin/motors/edit/{motors}', [MotorsController::class, 'edit'])->name('admin.motors.edit');

// Rute untuk menyimpan perubahan pada motor yang diedit
Route::put('admin/motors/update/{motors}', [MotorsController::class, 'update'])->name('admin.motors.update');

// Rute untuk menghapus motor
Route::delete('admin/motors/delete/{motors}', [MotorsController::class, 'destroy'])->name('admin.motors.destroy');

// Rute khusus untuk mengupdate data motor (seperti harga, transmisi, dll)
Route::put('admin/motors/update-data/{motorId}', [MotorsController::class, 'updateData'])->name('admin.motors.updateData');

// Rute khusus untuk mengupdate gambar motor
Route::put('admin/motors/update-image/{motorId}', [MotorsController::class, 'updateImage'])->name('admin.motors.updateImage');
Route::get('messasges', [\App\Http\Controllers\Admin\MesssageController::class,'index'])->name('messages.index');
Route::delete('messasges/{message}', [\App\Http\Controllers\Admin\MesssageController::class,'destroy'])->name('messages.destroy');

// Rute untuk halaman utama
Route::get('/', [WelcomeController::class, 'index'])->name('beranda');
Route::post('/', [WelcomeController::class, 'handlePost'])->name('handle.post');

// Rute untuk menampilkan halaman login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
// Rute untuk proses otentikasi pengguna
Route::post('/login', [LoginController::class, 'loginPost'])->name('login.post');

// Rute untuk registrasi
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

// Rute untuk logout GET
Route::get('/logout', [LoginController::class, 'logout'])->name('logout.get');

// Rute untuk logout POST
Route::post('/logout', [LoginController::class, 'logout'])->name('logout.post');

// Rute untuk input motor
Route::get('/inputmotor', [MotorController::class, 'inputMotor'])->name('input-motor');

// Rute untuk reset password
Route::get('/reset-password/{token}', 'App\Http\Controllers\CustomResetPasswordController@showResetForm')
    ->middleware(['guest'])
    ->name('password.reset');


// Rute untuk forgot password
Route::get('/forgot-password', [LoginController::class, 'forgot_password'])->name('forgot-password');
Route::post('/forgot-password-act', [LoginController::class, 'forgot_password_act'])->name('forgot-password-act');
Route::get('/validasi-forgot-password/{token}', [LoginController::class, 'validasi_forgot_password'])->name('validasi-forgot-password');
Route::post('/validasi-forgot-password', [LoginController::class, 'validasi_forgot_password_act'])->name('validasi-forgot-password-act');


// Rute untuk profil dengan middleware
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('dashboard')->group(function () {
    // Rute untuk dashboard admin
    Route::get('/admin', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');

    // Rute untuk dashboard user
    Route::get('/user', [WelcomeController::class, 'index'])->name('dashboard');
});
// Require the auth routes
require __DIR__.'/auth.php';
