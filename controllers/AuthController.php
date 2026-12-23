<?php
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    public function showLogin(string $error = '', string $username = ''): void
    {
        if (!empty($_SESSION['user'])) {
            redirect('dashboard');
        }
        require __DIR__ . '/../views/login.php';
    }

    public function login(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? ''))) {
            $this->showLogin('Your session expired. Please try again.', $username);
            return;
        }
        if ($username === '' || $password === '') {
            $this->showLogin('Please enter your username and password.', $username);
            return;
        }

        $user = User::verify($username, $password);
        if ($user === null) {
            $this->showLogin('Invalid username or password.', $username);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        redirect('dashboard');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        redirect('home');
    }
}
