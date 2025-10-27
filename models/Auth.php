<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Auth
{
    /* ===================== Session ===================== */

    private static function bootSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }
    }

    /* ===================== Login / Logout ===================== */

  
    public static function attempt(string $email, string $password): bool
    {
        self::bootSession();

        $pdo = DB::pdo();
        $st  = $pdo->prepare("SELECT * FROM users WHERE email=? AND is_active=1 LIMIT 1");
        $st->execute([$email]);
        $u = $st->fetch(PDO::FETCH_ASSOC);

        if ($u && password_verify($password, $u['password_hash'])) {
            $_SESSION['user_id']    = (int)$u['id'];
            $_SESSION['user_email'] = $u['email'];
            $_SESSION['user_name']  = $u['full_name'];

         
            $_SESSION['roles'] = self::roles((int)$u['id']);
            $_SESSION['perms'] = self::permissions((int)$u['id']);
            return true;
        }
        return false;
    }

    public static function logout(): void
    {
        self::bootSession();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        @session_destroy();
    }

    /* ===================== Current User ===================== */

    public static function userId(): ?int
    {
        self::bootSession();
        return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    }

    public static function user(): ?array
    {
        $uid = self::userId();
        if (!$uid) return null;
        $st = DB::pdo()->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
        $st->execute([$uid]);
        $u = $st->fetch(PDO::FETCH_ASSOC);
        return $u ?: null;
    }

    public static function check(): bool
    {
        return self::userId() !== null;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    /* ===================== Roles & Permissions ===================== */

    /** جميع أدوار المستخدم (بالأسماء) */
    public static function roles(int $userId): array
    {
        $pdo = DB::pdo();
        $st  = $pdo->prepare("
            SELECT r.name
            FROM user_roles ur
            JOIN roles r ON r.id = ur.role_id
            WHERE ur.user_id = ?
        ");
        $st->execute([$userId]);
        return array_column($st->fetchAll(PDO::FETCH_ASSOC), 'name');
    }

    /**
     * جميع الصلاحيات (بالأسماء) للمستخدم:
     * - الممنوحة عبر الأدوار (role_permissions)
     * - والمباشرة (user_permissions) إن وُجد الجدول
     */
    public static function permissions(int $userId): array
    {
        $pdo = DB::pdo();

      
        $rolePerms = $pdo->prepare("
            SELECT DISTINCT p.name
            FROM user_roles ur
            JOIN role_permissions rp ON rp.role_id = ur.role_id
            JOIN permissions p       ON p.id = rp.permission_id
            WHERE ur.user_id = ?
        ");
        $rolePerms->execute([$userId]);
        $a = array_column($rolePerms->fetchAll(PDO::FETCH_ASSOC), 'name');

       
        $direct = [];
        if (self::tableExists('user_permissions')) {
            $st = $pdo->prepare("
                SELECT DISTINCT p.name
                FROM user_permissions up
                JOIN permissions p ON p.id = up.permission_id
                WHERE up.user_id = ?
            ");
            $st->execute([$userId]);
            $direct = array_column($st->fetchAll(PDO::FETCH_ASSOC), 'name');
        }

        $all = array_values(array_unique(array_merge($a, $direct)));
        sort($all);
        return $all;
    }

  
    public static function isAdmin(): bool
    {
        self::bootSession();
        if (!self::check()) return false;

        if (!isset($_SESSION['roles']) || !is_array($_SESSION['roles'])) {
            $_SESSION['roles'] = self::roles((int)$_SESSION['user_id']);
        }
        return in_array('admin', $_SESSION['roles'] ?? [], true);
    }


    public static function can(string $perm): bool
    {
        if (!self::check()) return false;
        if (self::isAdmin()) return true;
        if (!isset($_SESSION['perms']) || !is_array($_SESSION['perms'])) {
            $_SESSION['perms'] = self::permissions((int)$_SESSION['user_id']);
        }
        return in_array($perm, $_SESSION['perms'] ?? [], true);
    }

   
    public static function hasPermission(int $userId, string $permName): bool
    {
        if ($userId <= 0) return false;

        if (in_array('admin', self::roles($userId), true)) {
            return true;
        }

        $pdo = DB::pdo();
        $sql = "
          SELECT 1
          FROM permissions p
          LEFT JOIN role_permissions rp ON rp.permission_id = p.id
          LEFT JOIN user_roles ur       ON ur.role_id = rp.role_id AND ur.user_id = ?
          LEFT JOIN user_permissions up ON up.permission_id = p.id AND up.user_id = ?
          WHERE p.name = ?
            AND (ur.user_id IS NOT NULL OR up.user_id IS NOT NULL)
          LIMIT 1
        ";
        $st = $pdo->prepare($sql);
        $st->execute([$userId, $userId, $permName]);
        return (bool)$st->fetchColumn();
    }


    public static function deny(string $message = '!!!!!', int $status = 403): void
    {
        http_response_code($status);

       
        if (function_exists('render')) {
            render('errors/forbidden', ['message' => $message]);
        } else {
          
            echo '<!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8">'
               . '<title>صلاحيات غير كافية</title>'
               . '<style>body{font-family:system-ui,Segoe UI,Roboto,Arial;direction:rtl;background:#f8fafc;color:#1f2937;padding:40px}'
               . '.card{max-width:560px;margin:auto;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:24px;box-shadow:0 1px 2px rgba(0,0,0,.04)}'
               . 'h1{font-size:22px;margin:0 0 10px}p{margin:0 0 16px}a{color:#2563eb;text-decoration:none;border:1px solid #d1d5db;padding:8px 14px;border-radius:8px}</style>'
               . '<div class="card"><h1>صلاحيات غير كافية</h1><p>'
               . htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
               . '</p><a href="/">الرجوع للصفحة الرئيسية</a></div></html>';
        }
        exit;
    }

       public static function requirePermission(string $perm): void
    {
        if (self::isAdmin()) return; // admin bypass

        $uid = self::userId();
        if (!$uid) {
            header('Location: /login');
            exit;
        }
        if (!self::hasPermission($uid, $perm)) {
            self::deny('!!!!!!!!!');
        }
    }

 
    public static function requireAdmin(): void
    {
        if (!self::isAdmin()) {
            self::deny('for admin only');
        }
    }

   
    public static function refreshSession(?int $userId = null): void
    {
        $uid = $userId ?? self::userId();
        if (!$uid) return;
        $_SESSION['roles'] = self::roles($uid);
        $_SESSION['perms'] = self::permissions($uid);
    }

    /* ===================== Helpers ===================== */

    private static function tableExists(string $table): bool
    {
        try {
            DB::pdo()->query("SELECT 1 FROM {$table} LIMIT 1");
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
