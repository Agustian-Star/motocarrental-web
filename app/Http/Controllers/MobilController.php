<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function inputMobil(){
        return view('user.input-mobil');
    }
}
