<?php
namespace App\Controllers;

use App\Models\Auth;
use App\Models\DB;
use PDO;

class RolePermissionController
{
    private PDO $pdo;

    public function __construct()
    {
      
        Auth::requireAdmin();
        $this->pdo = DB::pdo();
    }

  
    public function index(): void
    {
        $roles = $this->pdo->query("SELECT id, name, label FROM roles ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $perms = $this->pdo->query("SELECT id, name, label FROM permissions ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

        $pairs = $this->pdo->query("SELECT role_id, permission_id FROM role_permissions")->fetchAll(PDO::FETCH_ASSOC);
        $have = [];
        foreach ($pairs as $p) {
            $have[(int)$p['role_id']][(int)$p['permission_id']] = true;
        }

        render('admin/roles/perms', [
            'roles' => $roles,
            'perms' => $perms,
            'have'  => $have,
        ]);
    }

   
    public function save(): void
    {
        Auth::requireAdmin();

       
        $posted = $_POST['rp'] ?? [];

        $this->pdo->beginTransaction();

        try {
        
            $currentRows = $this->pdo->query("SELECT role_id, permission_id FROM role_permissions")->fetchAll(PDO::FETCH_ASSOC);
            $current = [];
            foreach ($currentRows as $r) {
                $current[(int)$r['role_id']][(int)$r['permission_id']] = true;
            }

          
            $new = [];
            foreach ($posted as $roleId => $permIds) {
                $roleId = (int)$roleId;
                if (!is_array($permIds)) continue;
                foreach ($permIds as $pid) {
                    $new[$roleId][(int)$pid] = true;
                }
            }

           
            $toInsert = [];
            $toDelete = [];

            
            foreach ($new as $rid => $set) {
                foreach ($set as $pid => $_) {
                    if (empty($current[$rid][$pid])) {
                        $toInsert[] = [$rid, $pid];
                    }
                }
            }

            
            foreach ($current as $rid => $set) {
                foreach ($set as $pid => $_) {
                    if (empty($new[$rid][$pid])) {
                        $toDelete[] = [$rid, $pid];
                    }
                }
            }

            if (!empty($toInsert)) {
                $st = $this->pdo->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
                foreach ($toInsert as [$rid, $pid]) {
                    $st->execute([$rid, $pid]);
                }
            }

            if (!empty($toDelete)) {
                $st = $this->pdo->prepare("DELETE FROM role_permissions WHERE role_id = ? AND permission_id = ?");
                foreach ($toDelete as [$rid, $pid]) {
                    $st->execute([$rid, $pid]);
                }
            }

            $this->pdo->commit();
            header('Location: /admin/roles/perms?ok=1');
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            http_response_code(500);
            echo "Failed to save permissions";
        }
    }
}
