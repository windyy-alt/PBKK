<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(
                session()->get('role') === 'admin' ? 'admin' : '/'
            );
        }

        return view('auth/form', [
            'title' => 'Login',
            'register' => false
        ]);
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/form', [
            'title' => 'Register',
            'register' => true
        ]);
    }

    public function store()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        if (!$this->validate([
            'name' => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[72]'
        ])) {
            return redirect()->back()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $saved = db_connect()->table('users')->insert([
            'name' => trim($this->request->getPost('name')),
            'email' => trim($this->request->getPost('email')),
            'password_hash' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => 'customer'
        ]);

        if (!$saved) {
            return redirect()->back()
                ->with('error', 'Registration failed.');
        }

        return redirect()->to('login')
            ->with('success', 'Account created! Please sign in.');
    }

    public function login()
    {
        if (!$this->validate([
            'email' => 'required|valid_email',
            'password' => 'required'
        ])) {
            return redirect()->back()
                ->with('error', 'Invalid email or password.');
        }

        $user = db_connect()->table('users')
            ->where('email', $this->request->getPost('email'))
            ->get()->getRowArray();

        if (!$user || !password_verify(
            $this->request->getPost('password'),
            $user['password_hash']
        )) {
            return redirect()->back()
                ->with('error', 'Invalid email or password.');
        }

        session()->regenerate(true);

        session()->set([
            'user_id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
            'logged_in' => true
        ]);

        return redirect()->to(
            $user['role'] === 'admin' ? 'admin' : '/'
        );
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }
}
