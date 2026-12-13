<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('user_id'))
        {
            return redirect()->to('/auth');
        }
        return view('home');
    }
    public function registrationForm()
    {
        return view('registrationForm');
    }
    public function loginForm()
    {
        return view('loginForm');
    }
}
