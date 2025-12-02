<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car\Car;
class UserController extends Controller

{
    public function dashboard()
    {
        $cars = Car::latest()->get();
        return view('user.dashboard', compact('cars'));
    }
}
