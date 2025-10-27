<?php
// المتغيرات القادمة: $roles, $perms, $have
?>
<style>
  .card { background:#fff; border:1px solid #e4e7eb; border-radius:12px; padding:1.2rem; }
  .toolbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; }
  .btn { display:inline-block; border-radius:6px; padding:.55rem 1rem; font-weight:600; font-size:.92rem; cursor:pointer; border:1px solid transparent; }
  .btn-primary { background:#4a90e2; color:#fff; }
  .btn-primary:hover { background:#357abd; }
  table { width:100%; border-collapse:collapse; }
  th, td { padding:.6rem .55rem; border-bottom:1px solid #eef1f4; text-align:center; }
  th { font-weight:700; font-size:.9rem; color:#2c3e50; background:#f8fafc; position:sticky; top:0; z-index:2; }
  td:first-child, th:first-child { text-align:left; }
  .hint { color:#7f8c9a; font-size:.9rem; margin-left:.5rem; }
  .ok { background:#e6ffed; border:1px solid #b7f5c5; color:#146c43; padding:.5rem .7rem; border-radius:8px; margin-bottom:10px; display:inline-block; }
</style>

<div class="card">
  <div class="toolbar">
    <h2 style="margin:0;font-size:1.1rem;">Roles ↔ Permissions</h2>
    <div>
      <span class="hint">Check to grant, uncheck to revoke</span>
    </div>
  </div>

  <?php if (!empty($_GET['ok'])): ?>
    <div class="ok">Saved successfully.</div>
  <?php endif; ?>

  <form method="post" action="/admin/roles/perms/save">
    <div style="overflow:auto; max-height:70vh;">
      <table>
        <thead>
          <tr>
            <th>Permission \ Role</th>
            <?php foreach ($roles as $role): ?>
              <th title="<?= htmlspecialchars($role['name']) ?>"><?= htmlspecialchars($role['label'] ?: $role['name']) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($perms as $perm): ?>
            <tr>
              <td style="text-align:left;">
                <strong><?= htmlspecialchars($perm['label'] ?: $perm['name']) ?></strong>
                <div class="hint"><?= htmlspecialchars($perm['name']) ?></div>
              </td>
              <?php foreach ($roles as $role): ?>
                <?php
                  $checked = !empty($have[(int)$role['id']][(int)$perm['id']]);
                ?>
                <td>
                  <input
                    type="checkbox"
                    name="rp[<?= (int)$role['id'] ?>][]" value="<?= (int)$perm['id'] ?>"
                    <?= $checked ? 'checked' : '' ?>>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div style="margin-top:1rem;">
      <button type="submit" class="btn btn-primary">Save Changes</button>
      <a href="/admin" class="btn" style="border:1px solid #e4e7eb;color:#2c3e50;background:#fff;">Back</a>
    </div>
  </form>
</div>
