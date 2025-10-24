<?php
namespace App\Controllers;

use App\Models\Auth;

class AuthController {
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';
            if (Auth::attempt($email, $pass)) {
                header('Location: /admin');
                exit;
            }
            $error = 'بيانات الدخول غير صحيحة.';
            render('auth/login', compact('error'));
            return;
        }
        render('auth/login');
    }

    public function logout(): void {
        Auth::logout();
        header('Location: /');
        exit;
    }
}
