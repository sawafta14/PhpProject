<?php
namespace App\Controllers;

use App\Models\Auth;
use App\Models\BaseModel;

class AdminResourceController {
    protected array $resources;

    public function __construct() {
        Auth::requireAdmin();
        $this->resources = require __DIR__ . '/../config/resources.php';
    }

    public function handle(string $resource, string $action, $id = null): void {
        if (!isset($this->resources[$resource])) { http_response_code(404); echo "Resource not found"; return; }
        $def = $this->resources[$resource];
        $model = new BaseModel($def['table'], $def['pk'] ?? 'id');

        if ($action === 'index') {
            $rows = $model->all(200, 0, $def['order'] ?? 'id DESC');
            render('admin/resource/index', compact('resource','def','rows'));
            return;
        }

        if ($action === 'create') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->collect($def, $_POST);
                $model->insert($data);
                header('Location: /admin/'.$resource);
                return;
            }
            render('admin/resource/form', ['resource'=>$resource, 'def'=>$def, 'row'=>null]);
            return;
        }

        if (strpos($action, 'edit') === 0 && $id) {
            $row = $model->find($id);
            if (!$row) { http_response_code(404); echo "Record not found"; return; }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->collect($def, $_POST, true);
                $model->update($id, $data);
                header('Location: /admin/'.$resource);
                return;
            }
            render('admin/resource/form', compact('resource','def','row'));
            return;
        }

        if (strpos($action, 'delete') === 0 && $id) {
            $model->delete($id);
            header('Location: /admin/'.$resource);
            return;
        }

        http_response_code(400);
        echo "Bad action";
    }

    private function collect(array $def, array $src, bool $isUpdate=false): array {
        $fields = $def['fields'];
        $data = [];
        foreach ($fields as $name => $meta) {
            if (!empty($meta['auto'])) continue;              // حقول تلقائية
            if (!array_key_exists($name, $src)) continue;     // غير مرسلة
            $val = is_string($src[$name]) ? trim($src[$name]) : $src[$name];
            if (($meta['type'] ?? '') === 'bool') {
                $val = ($val === '1' || $val === 1) ? 1 : 0;
            }
            $data[$name] = $val;
        }
        return $data;
    }
}
