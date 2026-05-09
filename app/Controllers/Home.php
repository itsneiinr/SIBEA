<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('home');
    }

    public function login_admin()
    {
        return view('login_admin');
    }

    public function login_mahasiswa()
    {
        return view('login_mahasiswa');
    }
}
