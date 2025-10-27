<?php
namespace App\Controllers;

use App\Models\Auth;
use App\Models\DB;

class AdminController
{
    public function dashboard(): void
    {
     
        Auth::requirePermission('view_admin');

        $pdo = DB::pdo();

        $stats = [
            'services'          => (int)$pdo->query("SELECT COUNT(*) FROM services")->fetchColumn(),
            'news_posts'        => (int)$pdo->query("SELECT COUNT(*) FROM news_posts")->fetchColumn(),
            'pages'             => (int)$pdo->query("SELECT COUNT(*) FROM pages")->fetchColumn(),
            'server_plans'      => (int)$pdo->query("SELECT COUNT(*) FROM server_plans")->fetchColumn(),

            'users'             => (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'roles'             => (int)$pdo->query("SELECT COUNT(*) FROM roles")->fetchColumn(),
            'categories'        => (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
            'media'             => (int)$pdo->query("SELECT COUNT(*) FROM media")->fetchColumn(),
            'settings'          => (int)$pdo->query("SELECT COUNT(*) FROM settings")->fetchColumn(),
            'menu_items'        => (int)$pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn(),
            'hero_slides'       => (int)$pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn(),
            'contact_messages'  => (int)$pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn(),
            'post_categories'   => (int)$pdo->query("SELECT COUNT(*) FROM post_categories")->fetchColumn(),
            'user_roles'        => (int)$pdo->query("SELECT COUNT(*) FROM user_roles")->fetchColumn(),
        ];

        render('admin/dashboard', compact('stats'));
    }
}
