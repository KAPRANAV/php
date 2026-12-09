<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', [
            'title' => 'Sign in — Northstar PeopleOS',
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email' => [
                'label' => 'Work Email',
                'rules' => 'required|valid_email',
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[6]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid email or password. Please verify your credentials.');
        }

        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
        ]);

        return redirect()->to('/dashboard')
            ->with('success', 'Welcome back, ' . $user['name'] . '.');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/register', [
            'title' => 'Create Account — Northstar PeopleOS',
        ]);
    }

    public function attemptRegister()
    {
        $rules = [
            'name' => [
                'label' => 'Full Name',
                'rules' => 'required|min_length[2]|max_length[100]',
            ],
            'email' => [
                'label' => 'Work Email',
                'rules' => 'required|valid_email|max_length[150]|is_unique[users.email]',
                'errors' => [
                    'is_unique' => 'An account with this email address already exists.',
                ],
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[6]|max_length[72]',
            ],
            'password_confirm' => [
                'label' => 'Confirm Password',
                'rules' => 'required|matches[password]',
                'errors' => [
                    'matches' => 'Password confirmation does not match.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userId    = $userModel->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'hr_manager',
        ]);

        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $userId,
            'user_name'  => trim((string) $this->request->getPost('name')),
            'user_email' => strtolower(trim((string) $this->request->getPost('email'))),
            'user_role'  => 'hr_manager',
        ]);

        return redirect()->to('/dashboard')
            ->with('success', 'Your workspace account has been created.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'You have been signed out.');
    }
}
