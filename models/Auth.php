<?php
namespace App\Models;

class Auth {
    public static function attempt(string $email, string $password): bool {
        $pdo = DB::pdo();
        $st = $pdo->prepare("SELECT * FROM users WHERE email=? AND is_active=1 LIMIT 1");
        $st->execute([$email]);
        $user = $st->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name']  = $user['full_name'];
            $_SESSION['roles']      = self::roles((int)$user['id']);
            return true;
        }
        return false;
    }

    public static function roles(int $userId): array {
        $pdo = DB::pdo();
        $st = $pdo->prepare("
          SELECT r.name FROM user_roles ur 
          JOIN roles r ON r.id=ur.role_id
          WHERE ur.user_id=?");
        $st->execute([$userId]);
        return array_column($st->fetchAll(), 'name');
    }

    public static function check(): bool {
        return !empty($_SESSION['user_id']);
    }

    public static function isAdmin(): bool {
        return self::check() && in_array('admin', $_SESSION['roles'] ?? [], true);
    }

    public static function requireAdmin(): void {
        if (!self::isAdmin()) {
            header('Location: /login');
            exit;
        }
    }

    public static function logout(): void {
        $_SESSION = [];
        session_destroy();
    }
}
