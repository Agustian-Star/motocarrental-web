<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Http\Request;


{
    // Redirect to the login page after successful registration
    return redirect()->route('login');
}


class RegisterController extends Controller
{
    use RegisteredUserController;

    protected $redirectTo = '/login';

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'regex:/^[a-zA-Z0-9]+$/u', 'max:255'], // Memastikan nama terdiri dari huruf dan/atau angka
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]+$/'], // Memastikan password terdiri dari minimal 8 karakter, termasuk minimal satu huruf dan satu angka
            'password_confirmation' => ['required', 'string', 'min:8', 'confirmed', 'regex:/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]+$/'], // Memastikan password terdiri dari minimal 8 karakter, termasuk minimal satu huruf dan satu angka
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'password_confirmation' => Hash::make($data['password_confirmation']),
            'usertype' => 'user',  'admin',
        ]);
    }

    protected function registered(Request $request, $user)
    {

        Session::put('previous_url', url()->previous());


        return redirect()->route('login');

    }

}
