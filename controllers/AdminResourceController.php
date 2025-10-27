<?php
namespace App\Controllers;

use App\Models\Auth;
use App\Models\BaseModel;
use App\Models\DB;
use PDO;
use RuntimeException;

class AdminResourceController
{
    protected array $resources;

    public function __construct()
    {
        // صلاحية دخول لوحة التحكم
        Auth::requirePermission('view_admin');

        $this->resources = require __DIR__ . '/../config/resources.php';
    }

    private function guardResource(string $resource): void
    {
        $permMap = [
            'users'           => 'manage.users',
            'roles'           => 'manage.roles',
            'media'           => 'manage.media',
            'menu_items'      => 'edit.menu',
            'pages'           => 'manage.pages',
            'services'        => 'manage.services',
            'news_posts'      => 'manage.news',
            'server_plans'    => 'manage.server_plans',
            'user_roles'      => 'manage.roles',
            'post_categories' => 'manage.news',
        ];
        $perm = $permMap[$resource] ?? 'view_admin';
        Auth::requirePermission($perm);
    }

    private function loadSelectOptions(array $src): array
    {
        $table = $src['table'];
        $value = $src['value'];
        $label = $src['label'];
        $order = $src['order'] ?? "$value ASC";
        $where = $src['where'] ?? '1=1';

        $pdo = DB::pdo();
        $sql = "SELECT {$value} AS v, {$label} AS t FROM {$table} WHERE {$where} ORDER BY {$order}";
        $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        $out = [];
        foreach ($rows as $r) {
            $out[(string)$r['v']] = $r['t'];
        }
        return $out;
    }

    private function enrichFieldDefinitions(array &$def): void
    {
        if (empty($def['fields'])) return;
        foreach ($def['fields'] as $name => $meta) {
            $type = $meta['type'] ?? 'text';

            if ($type === 'select' && isset($meta['source'])) {
                $def['fields'][$name]['options_dynamic'] = $this->loadSelectOptions($meta['source']);
            }

            if ($type === 'select_or_upload') {
                if (isset($meta['source'])) {
                    $def['fields'][$name]['options_dynamic'] = $this->loadSelectOptions($meta['source']);
                }
                if (!isset($def['fields'][$name]['upload'])) {
                    $def['fields'][$name]['upload'] = [
                        'input_name' => $name . '_file',
                        'dest'       => '/uploads',
                        'allowed'    => ['image/jpeg','image/png','image/webp','image/gif'],
                        'max_bytes'  => 2 * 1024 * 1024,
                    ];
                }
            }
        }
    }

    /**
     * يرفع ملف إلى /public/uploads (أو المسار المعطى) ويُدخل صفاً في جدول media ويُرجع media.id
     */
    private function handleUpload(array $upload): int
    {
        $input = $upload['input_name'];
        if (!isset($_FILES[$input]) || $_FILES[$input]['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload not found');
        }

        $tmp  = $_FILES[$input]['tmp_name'];
        $mime = mime_content_type($tmp) ?: 'application/octet-stream';
        $size = $_FILES[$input]['size'];

        // السماح فقط بأنواع الـ MIME المعروفة
        $allowed = $upload['allowed'] ?? [
            'image/jpeg','image/png','image/webp','image/gif',
            'application/pdf',
            'video/mp4','video/webm','video/ogg'
        ];
        if (!in_array($mime, $allowed, true)) {
            throw new RuntimeException('Invalid file type');
        }
        if (!empty($upload['max_bytes']) && $size > $upload['max_bytes']) {
            throw new RuntimeException('File too large');
        }

        $ext      = pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION) ?: 'bin';
        $base     = pathinfo($_FILES[$input]['name'], PATHINFO_FILENAME);
        $safeBase = preg_replace('~[^a-zA-Z0-9_\-]~', '_', $base);
        $fname    = $safeBase . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;

        $destWeb = rtrim($upload['dest'] ?? '/uploads', '/') . '/' . $fname;

        // المسار الفعلي تحت public/
        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? dirname(__DIR__, 2) . '/public';
        $absPath = rtrim($docRoot, '/') . $destWeb;

        if (!is_dir(dirname($absPath))) {
            @mkdir(dirname($absPath), 0775, true);
        }
        if (!move_uploaded_file($tmp, $absPath)) {
            throw new RuntimeException('Failed to move upload');
        }

        $pdo = DB::pdo();
        $st  = $pdo->prepare(
            "INSERT INTO media (file_name, file_path, mime_type, created_at) VALUES (?,?,?,NOW())"
        );
        $st->execute([$fname, $destWeb, $mime]);

        return (int)$pdo->lastInsertId();
    }

    /**
     * يجمع بيانات النموذج بحسب تعريف الحقول
     * - يدعم select_or_upload (يرفع لو في ملف وإلا يستخدم القيمة المختارة)
     * - يدعم bool
     * - يدعم date (تطبيع إلى Y-m-d واستعمال default عند الحاجة)
     * - يدعم password: يحوّل الحقل 'password' إلى 'password_hash'
     */
    private function collect(array $def, array $src, bool $isUpdate = false): array
    {
        $fields = $def['fields'] ?? [];
        $data   = [];

        foreach ($fields as $name => $meta) {
            if (!empty($meta['auto'])) continue;

            $type = $meta['type'] ?? 'text';

            // select_or_upload
            if ($type === 'select_or_upload') {
                $upload = $meta['upload'] ?? [
                    'input_name' => $name . '_file',
                    'dest'       => '/uploads',
                    'allowed'    => ['image/jpeg','image/png','image/webp','image/gif'],
                    'max_bytes'  => 2 * 1024 * 1024,
                ];

                $selectedId = null;
                if (array_key_exists($name, $src) && $src[$name] !== '') {
                    $selectedId = (int)$src[$name];
                }

                if (isset($_FILES[$upload['input_name']]) && $_FILES[$upload['input_name']]['error'] === UPLOAD_ERR_OK) {
                    $data[$name] = $this->handleUpload($upload);
                } else {
                    $data[$name] = $selectedId ?: null;
                }
                continue;
            }

            // date (YYYY-MM-DD) + default عند الفراغ
            if ($type === 'date') {
                $v = $src[$name] ?? '';
                if ($v === '' && isset($meta['default'])) {
                    $v = $meta['default']; // مثل date('Y-m-d') من الكونفيج
                }
                if ($v !== '') {
                    $dt = \DateTime::createFromFormat('Y-m-d', (string)$v);
                    $v  = $dt ? $dt->format('Y-m-d') : null;
                } else {
                    $v = null;
                }
                $data[$name] = $v;
                continue;
            }

            // bool
            if ($type === 'bool') {
                $data[$name] = (isset($src[$name]) && ($src[$name] === '1' || $src[$name] === 1 || $src[$name] === 'on')) ? 1 : 0;
                continue;
            }

            // باقي الأنواع
            if (!array_key_exists($name, $src)) continue;
            $val = is_string($src[$name]) ? trim($src[$name]) : $src[$name];
            if (($meta['nullable'] ?? false) && $val === '') {
                $val = null;
            }

            // password → password_hash
            if ($name === 'password') {
                // في الإنشاء: لو فاضي، ما منضيف hash (اختياري حسب احتياجك)
                // في التعديل: لو فاضي، منترك الباس كما هو
                if ($val !== '' && $val !== null) {
                    $data['password_hash'] = password_hash((string)$val, PASSWORD_DEFAULT);
                }
                // لا نخزن قيمة 'password' الخام
                continue;
            }

            $data[$name] = $val;
        }

        return $data;
    }

    /* ================== Actions ================== */

    public function handle(string $resource, string $action, $id = null): void
    {
        if (!isset($this->resources[$resource])) {
            http_response_code(404);
            echo "Resource not found";
            return;
        }

        $def = $this->resources[$resource];

        // صلاحية خاصة بالمورد
        $this->guardResource($resource);

        $model = new BaseModel($def['table'], $def['pk'] ?? 'id');

        // index
        if ($action === 'index') {
            $rows = $model->all(200, 0, $def['order'] ?? 'id DESC');
            render('admin/resource/index', compact('resource', 'def', 'rows'));
            return;
        }

        // create
        if ($action === 'create') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // حالة media: الحقل 'file' افتراضي (virtual) — نرفع وندخل السجل مباشرة
                if ($resource === 'media' && isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
                    try {
                        $this->handleUpload([
                            'input_name' => 'file',
                            'dest'       => '/uploads',
                            // نقبل صور + PDF + فيديوهات شائعة
                            'allowed'    => [
                                'image/jpeg','image/png','image/webp','image/gif',
                                'application/pdf',
                                'video/mp4','video/webm','video/ogg'
                            ],
                            'max_bytes'  => 2 * 1024 * 1024, // يمكنك رفعه إذا أردت
                        ]);
                        header('Location: /admin/media');
                        return;
                    } catch (RuntimeException $e) {
                        $error = $e->getMessage();
                        $this->enrichFieldDefinitions($def);
                        render('admin/resource/form', ['resource' => $resource, 'def' => $def, 'row' => null, 'error' => $error]);
                        return;
                    }
                }

                $data = $this->collect($def, $_POST);
                $model->insert($data);
                header('Location: /admin/' . $resource);
                return;
            }
            $this->enrichFieldDefinitions($def);
            render('admin/resource/form', ['resource' => $resource, 'def' => $def, 'row' => null]);
            return;
        }

        // edit
        if (strpos($action, 'edit') === 0 && $id) {
            $row = $model->find($id);
            if (!$row) {
                http_response_code(404);
                echo "Record not found";
                return;
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->collect($def, $_POST, true);
                $model->update($id, $data);
                header('Location: /admin/' . $resource);
                return;
            }

            $this->enrichFieldDefinitions($def);
            render('admin/resource/form', compact('resource', 'def', 'row'));
            return;
        }

        // delete
        if (strpos($action, 'delete') === 0 && $id) {
            $model->delete($id);
            header('Location: /admin/' . $resource);
            return;
        }

        http_response_code(400);
        echo "Bad action";
    }
}
