<?php

namespace App\Http\Controllers;
use App\Models\User;

abstract class Controller
{
    public function someMethod()
    {
        $data = $this->getAllUsers();
        return view('some.view', compact('data'));
    }

    public function userDashboard()
    {
        $data = $this->getAllUsers();
        return view('user.dashboard', compact('data'));
    }

    public function adminDashboard()
    {
        $data = $this->getAllUsers();
        return view('admin.dashboard', compact('data'));
    }

    private function getAllUsers()
    {
        return User::all();
    }
}
