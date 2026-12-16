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
            'password' => 'required|min_length[8]',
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
            //In the "where" column, a value "0" indicates that the winter activity should take place indoors, while "1" indicates that it should take place outdoors
            //In the "budget" column, the varying dollar amounts represent the cost of the winter activity
            $ideaModel->insertBatch([
                [
                    'description' => 'Make homemade pizza together (knead the dough, prepare a quick sauce, get the toppings and oven ready, assemble the pizza, and bake it)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Host a board game night (select games, prepare food and drinks, set the atmosphere, and handle the organization)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Watch a Christmas movie marathon (for example, "Home Alone", "The Grinch", "The Christmas Chronicles", "The Holiday", "Love Actually", "Holidate", "Klaus", "The Polar Express", "A Christmas Carol")',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, rain, frost',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Bake gingerbread cookies (prepare wheat flour, butter, sugar, honey, an egg, baking soda, and spices; mix the base; add the dry ingredients; chill; cut out shapes; and bake)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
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