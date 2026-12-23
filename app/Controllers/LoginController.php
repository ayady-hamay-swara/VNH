<?php

namespace App\Controllers;

use App\Controller;
use App\Models\Fan;
use App\Models\User;

class LoginController extends Controller
{
    public function register()
    {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            $_SESSION['flash_error'] = 'Name, email, and password are required.';
            header('Location: /VNH/register');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Enter a valid email address.';
            header('Location: /VNH/register');
            return;
        }

        if ($password !== $passwordConfirmation) {
            $_SESSION['flash_error'] = 'Passwords do not match.';
            header('Location: /VNH/register');
            return;
        }

        if (strlen($password) < 8) {
            $_SESSION['flash_error'] = 'Password must be at least 8 characters.';
            header('Location: /VNH/register');
            return;
        }

        if (User::findByEmail($email) !== null) {
            $_SESSION['flash_error'] = 'An account with this email already exists.';
            header('Location: /VNH/register');
            return;
        }

        $user = new User([
            'name' => $name,
            'email' => $email,
            'is_admin' => 0,
            'is_active' => 1,
        ]);
        $user->setPassword($password);

        $connection = User::getConnection();

        try {
            $connection->beginTransaction();

            if (!$user->save()) {
                throw new \RuntimeException('Could not save user account.');
            }

            $fan = new Fan([
                'user_id' => (int) $user->id,
                'display_name' => $name,
            ]);

            if (!$fan->save()) {
                throw new \RuntimeException('Could not create fan profile.');
            }

            $connection->commit();
        } catch (\Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }

            $_SESSION['flash_error'] = 'Registration failed.';
            header('Location: /VNH/register');
            return;
        }

        $_SESSION['flash_success'] = 'Registration successful. Please log in.';
        header('Location: /VNH/login');
        exit;
    }

    public function login(): void
    {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $_SESSION['flash_error'] = 'Email and password are required.';
            header('Location: /VNH/login');
            return;
        }

        $user = User::findByEmail($email);

        if (
            $user === null
            || !isset($user->password)
            || !$user->checkPassword($password)
        ) {
            $_SESSION['flash_error'] = 'Invalid email or password.';
            header('Location: /VNH/login');
            return;
        }

        if (!$user->isActive()) {
            $_SESSION['flash_error'] = 'This account is inactive.';
            header('Location: /VNH/login');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->name;
        $_SESSION['is_admin'] = $user->isAdmin();

        $_SESSION['flash_success'] = 'Welcome, ' . $user->name . '!';
        header('Location: ' . ($user->isAdmin() ? '/VNH/admin/dashboard' : '/VNH/newshub'));
        exit;
    }
}
