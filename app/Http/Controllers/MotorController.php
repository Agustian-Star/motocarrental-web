<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MotorController extends Controller
{   #SewaSekarang
    public function InputMotor(){
        return view('user.input-motor');
    }

    public function daftarmotor(){
        return view('user.dashboard');
    }
}
