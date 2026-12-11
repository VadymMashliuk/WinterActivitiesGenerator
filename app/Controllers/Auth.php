<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Idea;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('user_id'))
        {
            return redirect()->to('/');
        }
        return view('auth');
    }
    public function register()
    {
        $rules =
        [
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[8]|',
        ];
        if (!$this->validate($rules))
        {
            return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
        }
        $db = \Config\Database::connect();
        $userModel = new User();
        $ideaModel = new Idea();
        $db->transBegin();
        try
        {
            $userModel->insert([
                'username' => $this->request->getPost('username'),
                'passwordHash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'isActive' => 1
            ]);
            $userId = $db->insertID();
            $ideaModel->insertBatch([
                ['users_id' => $userId],
                ['users_id' => $userId]
            ]);
            if ($db->transStatus() === false)
            {
                throw new \RuntimeException('Error writing to the database');
            }
            $db->transCommit();
            return redirect()->to('/auth')->with('success', 'Registration successful!');
        }
        catch (\Throwable $e)
        {
            $db->transRollback();
            log_message('error', $e->getMessage());
            return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to create an account');
        }
    }
    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $userModel = new User();
        $user = $userModel->where('username', $username)
        ->first();
        if (!$user || !password_verify($password, $user['passwordHash']))
        {
            return redirect()->back()
            ->with('error', 'Incorrect login or password');
        }
        if ((int) $user['isActive'] !== 1)
        {
            return redirect()->back()
            ->with('error', 'Your account is inactive');
        }
        $session = session();
        $session->regenerate();
        $session->set([
            'user_id' => $user['id'],
            'username' => $user['username']
        ]);
        return redirect()->to('/');
    }
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }
}