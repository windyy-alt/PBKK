<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register(): string
    {
        return view('auth/register');
    }

    public function login(): string
    {
        return view('auth/login');
    }

    public function store()
    {
        $data = [
            'name' => trim((string) $this->request->getPost('name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
            'password_confirm' => (string) $this->request->getPost('password_confirm'),
        ];

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email|max_length[255]|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validateData($data, $rules)) {
            return view('auth/register', [
                'errors' => $this->validator->getErrors(),
                'values' => [
                    'name' => $data['name'],
                    'email' => $data['email'],
                ],
            ]);
        }

        $userModel = new UserModel();

        $userModel->insert([
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            ),
        ]);

        return redirect()
            ->to(site_url('register'))
            ->with('success', 'Akun berhasil dibuat!');
    }


    public function attempt()
    {
        $email = strtolower(trim(
            (string) $this->request->getPost('email')
        ));

        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();

        $user = $userModel
            ->where('email', $email)
            ->first();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return redirect()
                ->to(site_url('login'))
                ->with('error', 'Email atau password salah.');
        }

        // Buat session baru setelah login berhasil
        $session = session();
        $session->regenerate(true);

        $session->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
            'user_role' => $user['role'],
        ]);

        // Arahkan berdasarkan role
        if ($user['role'] === 'admin') {
            return redirect()->to(site_url('admin'));
        }

        return redirect()->to(site_url('explore'));
    }


    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }


}
