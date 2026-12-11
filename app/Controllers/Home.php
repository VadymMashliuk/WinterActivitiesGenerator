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
}
