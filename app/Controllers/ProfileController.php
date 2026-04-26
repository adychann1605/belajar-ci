<?php

namespace App\Controllers;

class ProfileController extends BaseController
{
    public function index(): string
    {
        $data = [
            'username' => session()->get('username'),
            'role' => session()->get('role'),
            'email' => session()->get('email'),
            'login_time' => session()->get('login_time'),
            'status' => session()->get('isLoggedIn') ? 'Sudah Login' : 'Belum Login'
        ];

        return view('v_profile', $data);
    }
}