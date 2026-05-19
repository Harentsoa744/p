<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('Accueil');
    }
    public function complete(): string
    {
        return view('Template');
    }
    public function login(): string
    {
        return view('login');
    }
}
