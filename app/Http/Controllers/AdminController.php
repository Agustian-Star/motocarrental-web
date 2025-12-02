<?php

namespace App\Http\Controllers;
use App\Models\Car\Car;
use App\Models\Motors\Motors;

class AdminController extends Controller
{
    public function dashboard()
    {
    $cars = Car::latest()->get();
    $motors = Motors::latest()->get();
    return view('admin.dashboard', compact('cars', 'motors'));

    }
}
