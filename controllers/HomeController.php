<?php
namespace App\Controllers;

use PDO;
use App\Models\DB;

class HomeController {
    protected PDO $pdo;

    public function __construct() {
        $this->pdo = DB::pdo();
    }

 
    public function index(): void {
       
        $settings = [];
        foreach ($this->pdo->query("SELECT `key`,`value` FROM settings") as $row) {
            $settings[$row['key']] = $row['value'];
        }

     
        $services = $this->pdo->query("
            SELECT id, title, slug, summary, icon
            FROM services
            WHERE is_published = 1
            ORDER BY id DESC
            LIMIT 12
        ")->fetchAll();

        
        $server_plans = $this->pdo->query("
            SELECT *
            FROM server_plans
            WHERE is_active = 1
            ORDER BY is_featured DESC, id DESC
            LIMIT 6
        ")->fetchAll();

        
        $news = $this->pdo->query("
            SELECT n.id, n.title, n.slug, n.summary, n.published_at,
                   m.file_path AS cover_image_path
            FROM news_posts n
            LEFT JOIN media m ON m.id = n.cover_image_id
            WHERE n.is_published = 1
            ORDER BY n.published_at DESC, n.id DESC
            LIMIT 9
        ")->fetchAll();

        render('home/index', compact('settings', 'services', 'server_plans', 'news'));
    }

 
    public function page(string $slug): void {
        $st = $this->pdo->prepare("SELECT * FROM pages WHERE slug=? AND is_published=1");
        $st->execute([$slug]);
        $page = $st->fetch();
        if (!$page) {
            http_response_code(404);
            echo "Page not found";
            return;
        }
        $settings = $this->getSettings();
        render('home/page', compact('settings', 'page'));
    }

    
    public function service(string $slug): void {
        $st = $this->pdo->prepare("SELECT * FROM services WHERE slug=? AND is_published=1");
        $st->execute([$slug]);
        $service = $st->fetch();
        if (!$service) {
            http_response_code(404);
            echo "Service not found";
            return;
        }
        $settings = $this->getSettings();
        render('home/service', compact('settings', 'service'));
    }

 
    public function newsShow(string $slug): void {
        $st = $this->pdo->prepare("
            SELECT n.*, m.file_path AS cover_image_path
            FROM news_posts n
            LEFT JOIN media m ON m.id = n.cover_image_id
            WHERE n.slug=? AND n.is_published=1
        ");
        $st->execute([$slug]);
        $post = $st->fetch();
        if (!$post) {
            http_response_code(404);
            echo "Post not found";
            return;
        }
        $settings = $this->getSettings();
        render('home/news_show', compact('settings', 'post'));
    }

   
    public function services(): void {
        $services = $this->pdo->query("
            SELECT id, title, slug, summary, icon
            FROM services
            WHERE is_published=1
            ORDER BY id DESC
        ")->fetchAll();
        $settings = $this->getSettings();
        render('home/services', compact('settings', 'services'));
    }


    public function plans(): void {
        $server_plans = $this->pdo->query("
            SELECT *
            FROM server_plans
            WHERE is_active=1
            ORDER BY is_featured DESC, id DESC
        ")->fetchAll();
        $settings = $this->getSettings();
        render('home/plans', compact('settings', 'server_plans'));
    }


    public function newsList(): void {
        $news = $this->pdo->query("
            SELECT n.id, n.title, n.slug, n.summary, n.published_at,
                   m.file_path AS cover_image_path
            FROM news_posts n
            LEFT JOIN media m ON m.id = n.cover_image_id
            WHERE n.is_published=1
            ORDER BY n.published_at DESC, n.id DESC
        ")->fetchAll();
        $settings = $this->getSettings();
        render('home/news_list', compact('settings', 'news'));
    }

  
    public function contact(): void {
        $settings = $this->getSettings();
        render('home/contact', compact('settings'));
    }

    
    private function getSettings(): array {
        $arr = [];
        foreach ($this->pdo->query("SELECT `key`,`value` FROM settings") as $row) {
            $arr[$row['key']] = $row['value'];
        }
        return $arr;
    }
}
