<?php
declare(strict_types=1);

namespace App\Controllers;

use PDO;
use App\Models\DB;

class HomeController
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = DB::pdo();

    }

  
    public function index(): void
    {
      
        $settings = $this->getSettings();

       
        $services = $this->pdo->query("
            SELECT s.id, s.title, s.slug, s.summary, s.icon,
                   m.file_path AS image_path
            FROM services s
            LEFT JOIN media m ON m.id = s.image_id
            WHERE s.is_published = 1
            ORDER BY s.id DESC
            LIMIT 12
        ")->fetchAll(PDO::FETCH_ASSOC);

        
        $server_plans = $this->pdo->query("
            SELECT id, name, slug, price, period, cpu, ram, storage, bandwidth, features,
                   is_featured, is_active
            FROM server_plans
            WHERE is_active = 1
            ORDER BY is_featured DESC, id DESC
            LIMIT 6
        ")->fetchAll(PDO::FETCH_ASSOC);

       
        $news = $this->pdo->query("
            SELECT n.id, n.title, n.slug, n.summary, n.published_at,
                   m.file_path AS cover_image_path
            FROM news_posts n
            LEFT JOIN media m ON m.id = n.cover_image_id
            WHERE n.is_published = 1
            ORDER BY n.published_at DESC, n.id DESC
            LIMIT 9
        ")->fetchAll(PDO::FETCH_ASSOC);

        render('home/index', compact('settings', 'services', 'server_plans', 'news'));
    }

  
    public function page(string $slug): void
    {
        $st = $this->pdo->prepare("
            SELECT p.*,
                   m.file_path AS hero_image_path
            FROM pages p
            LEFT JOIN media m ON m.id = p.hero_image_id
            WHERE p.slug = ? AND p.is_published = 1
            LIMIT 1
        ");
        $st->execute([$slug]);
        $page = $st->fetch(PDO::FETCH_ASSOC);

        if (!$page) {
            http_response_code(404);
            echo "Page not found";
            return;
        }

        $settings = $this->getSettings();
      
        render('home/page', compact('settings', 'page'));
    }


    public function service(string $slug): void
    {
        $st = $this->pdo->prepare("
            SELECT s.*,
                   m.file_path AS image_path
            FROM services s
            LEFT JOIN media m ON m.id = s.image_id
            WHERE s.slug = ? AND s.is_published = 1
            LIMIT 1
        ");
        $st->execute([$slug]);
        $service = $st->fetch(PDO::FETCH_ASSOC);

        if (!$service) {
            http_response_code(404);
            echo "Service not found";
            return;
        }

        $settings = $this->getSettings();
        // ملاحظة: تأكدي أن لديك view باسم home/service.php
        render('home/service', compact('settings', 'service'));
    }

    /** Single news post by slug */
    public function newsShow(string $slug): void
    {
        $st = $this->pdo->prepare("
            SELECT n.*,
                   m.file_path AS cover_image_path
            FROM news_posts n
            LEFT JOIN media m ON m.id = n.cover_image_id
            WHERE n.slug = ? AND n.is_published = 1
            LIMIT 1
        ");
        $st->execute([$slug]);
        $post = $st->fetch(PDO::FETCH_ASSOC);

        if (!$post) {
            http_response_code(404);
            echo "Post not found";
            return;
        }

        $settings = $this->getSettings();
        // ملاحظة: تأكدي أن لديك view باسم home/news_show.php
        render('home/news_show', compact('settings', 'post'));
    }

    /** Services listing */
    public function services(): void
    {
        $services = $this->pdo->query("
            SELECT s.id, s.title, s.slug, s.summary, s.icon,
                   m.file_path AS image_path
            FROM services s
            LEFT JOIN media m ON m.id = s.image_id
            WHERE s.is_published = 1
            ORDER BY s.id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $settings = $this->getSettings();
        render('home/services', compact('settings', 'services'));
    }

    /** Plans listing */
    public function plans(): void
    {
        $server_plans = $this->pdo->query("
            SELECT id, name, slug, price, period, cpu, ram, storage, bandwidth, features,
                   is_featured, is_active
            FROM server_plans
            WHERE is_active = 1
            ORDER BY is_featured DESC, id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $settings = $this->getSettings();
        render('home/plans', compact('settings', 'server_plans'));
    }

    /** News list */
    public function newsList(): void
    {
        $news = $this->pdo->query("
            SELECT n.id, n.title, n.slug, n.summary, n.published_at,
                   m.file_path AS cover_image_path
            FROM news_posts n
            LEFT JOIN media m ON m.id = n.cover_image_id
            WHERE n.is_published = 1
            ORDER BY n.published_at DESC, n.id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $settings = $this->getSettings();
        render('home/news_list', compact('settings', 'news'));
    }

    /** Contact page */
    public function contact(): void
    {
        $settings = $this->getSettings();
        render('home/contact', compact('settings'));
    }

    /* ====================== Helpers ====================== */

    private function getSettings(): array
    {
        $arr = [];
        $q = $this->pdo->query("SELECT `key`, `value` FROM settings");
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $arr[$row['key']] = $row['value'];
        }
        return $arr;
    }
}
