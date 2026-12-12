<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    // Display registration page
    public function signup()
    {
        return view('signup');
    }

    // Process user registration
    public function register()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return view('signup', [
                'validation' => $this->validator
            ]);
        }

        $userModel = new UserModel();

        $saved = $userModel->save([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => 'user'
        ]);

        if (!$saved) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to create your account. Please try again.');
        }

        return redirect()->to('/login')
            ->with('success', 'Registration successful! Please login.');
    }

    // Display login page
    public function login()
    {
        return view('login');
    }

    // Process user login
    public function authenticate()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return view('login', [
                'validation' => $this->validator
            ]);
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        $user = $userModel
            ->where('email', $email)
            ->first();

        // Check user and password
        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->to('/login')
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }

        // Regenerate session ID after login
        $session = session();
        $session->regenerate(true);

        // Store user details in session
        $session->set([
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'user_role' => $user['role'],
            'isLoggedIn' => true
        ]);

        // Redirect based on role
        if ($user['role'] === 'admin') {
            return redirect()->to('/admin');
        }

        return redirect()->to('/');
    }

    // Logout user
    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')
            ->with('success', 'You have logged out successfully.');
    }
}
