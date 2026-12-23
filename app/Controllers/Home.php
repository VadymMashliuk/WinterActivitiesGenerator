<?php

namespace App\Controllers;

use App\Models\Idea;

class Home extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('user_id'))
        {
            return redirect()->to('/auth');
        }
        $db = \Config\Database::connect();
        $ideaModel = new Idea();
        $ideas = $ideaModel->where('users_id', session()->get('user_id'))
        ->findAll();
        return view('home', $ideas);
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
