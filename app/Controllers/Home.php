<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_page');
    }

    public function login(): string
    {
        return view('login_page');
    }
}
