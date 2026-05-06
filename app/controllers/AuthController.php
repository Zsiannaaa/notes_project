<?php

namespace App\Controllers;

use App\Models\UserModel;
use Flight;

class AuthController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function loginForm(): void
    {
        Flight::render('auth/login', [
            'title' => 'Login',
        ]);
    }

    public function login(): void
    {
        $csrf   = $_POST['csrf_token'] ?? '';
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!csrf_verify($csrf)) {
            set_flash_error('Invalid security token. Please try again.');
            Flight::redirect('/login');
            return;
        }

        if ($email === '' || $password === '') {
            set_flash_error('Please fill in all fields.');
            $_SESSION['old']['email'] = $email;
            Flight::redirect('/login');
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            set_flash_error('Invalid email or password.');
            $_SESSION['old']['email'] = $email;
            Flight::redirect('/login');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        set_flash_success('Welcome back, ' . $user['name'] . '!');
        Flight::redirect('/dashboard');
    }

    public function registerForm(): void
    {
        Flight::render('auth/register', [
            'title' => 'Register',
        ]);
    }

    public function register(): void
    {
        $csrf              = $_POST['csrf_token'] ?? '';
        $name              = trim($_POST['name'] ?? '');
        $email             = trim($_POST['email'] ?? '');
        $password          = $_POST['password'] ?? '';
        $password_confirmation = $_POST['password_confirmation'] ?? '';

        if (!csrf_verify($csrf)) {
            set_flash_error('Invalid security token. Please try again.');
            Flight::redirect('/register');
            return;
        }

        if ($name === '' || $email === '' || $password === '') {
            set_flash_error('Please fill in all fields.');
            $_SESSION['old'] = $_POST;
            Flight::redirect('/register');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash_error('Please enter a valid email address.');
            $_SESSION['old'] = $_POST;
            Flight::redirect('/register');
            return;
        }

        if (strlen($password) < 6) {
            set_flash_error('Password must be at least 6 characters.');
            $_SESSION['old'] = $_POST;
            Flight::redirect('/register');
            return;
        }

        if ($password !== $password_confirmation) {
            set_flash_error('Passwords do not match.');
            $_SESSION['old'] = $_POST;
            Flight::redirect('/register');
            return;
        }

        $existing = $this->userModel->findByEmail($email);
        if ($existing) {
            set_flash_error('An account with this email already exists.');
            $_SESSION['old'] = $_POST;
            Flight::redirect('/register');
            return;
        }

        $this->userModel->insert([
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
            'role'     => 'user',
        ]);

        set_flash_success('Registration successful! You can now log in.');
        Flight::redirect('/login');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        Flight::redirect('/login');
    }
}
