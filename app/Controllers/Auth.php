<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    // Display sign-in page
    public function signin()
    {
        if (session()->get('isLoggedIn') === true) {
            return redirect()->to(site_url('mahasiswa'));
        }

        return view('auth/signin', [
            'title' => 'Sign In',
        ]);
    }

    // Authenticate user
    public function attempt()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('signin'))
                ->withInput()
                ->with('error', 'Please enter a valid email and password.');
        }

        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        // Find user from ci_news.users
        $user = $this->userModel
            ->where('email', $email)
            ->first();

        // Verify password hash
        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->to(site_url('signin'))
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }

        // Prevent session fixation
        session()->regenerate(true);

        // Save authentication session
        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to(site_url('mahasiswa'));
    }

    // Logout
    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('signin'))
            ->with('success', 'You have successfully signed out.');
    }
}