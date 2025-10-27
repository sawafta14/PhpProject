<?php
// This view renders a create/edit form using $def (resource definition), $row (existing record), $resource, $error
?>

<style>
  .form-header { margin-bottom: 1.8rem; }
  .form-title { font-size: 1.6rem; font-weight: 600; color: #2c3e50; margin-bottom: 0.4rem; letter-spacing: -0.01em; }
  .form-subtitle { color: #7f8c9a; font-size: 0.93rem; line-height: 1.5; }
  .form-card { background: white; border-radius: 12px; padding: 1.8rem; box-shadow: 0 1px 2px rgba(0,0,0,.04); border: 1px solid #e4e7eb; }
  .form-group { margin-bottom: 1.3rem; }
  .form-label { font-weight: 500; color: #2c3e50; margin-bottom: .5rem; font-size: .93rem; display: block; }
  .form-control,.form-select { border: 1.5px solid #e4e7eb; border-radius: 6px; padding: .7rem 1rem; font-size: .93rem; transition: all .25s ease; width:100%; background:#fafbfc; color:#2c3e50; }
  .form-control:focus,.form-select:focus { border-color:#4a90e2; box-shadow:0 0 0 3px rgba(74,144,226,.1); outline:none; background:#fff; }
  .form-control:hover,.form-select:hover { border-color:#cbd5e0; background:#fff; }
  .form-control::placeholder { color:#8895a7; }
  .form-actions { display:flex; gap:.7rem; margin-top:1.8rem; padding-top:1.8rem; border-top:1px solid #e4e7eb; }
  .btn-save { background:#4a90e2; color:#fff; border:none; padding:.7rem 1.8rem; border-radius:6px; font-weight:500; transition:all .25s; cursor:pointer; font-size:.93rem; }
  .btn-save:hover { background:#357abd; transform:translateY(-1px); box-shadow:0 3px 8px rgba(74,144,226,.25); }
  .btn-cancel { background:#fff; color:#5a6c7d; border:1.5px solid #e4e7eb; padding:.7rem 1.8rem; border-radius:6px; font-weight:500; transition:all .25s; text-decoration:none; display:inline-flex; align-items:center; cursor:pointer; font-size:.93rem; }
  .btn-cancel:hover { background:#f5f7fa; color:#2c3e50; border-color:#cbd5e0; transform:translateY(-1px); }
  textarea.form-control { resize:vertical; min-height:110px; line-height:1.6; font-family:inherit; }
  .boolean-select { cursor:pointer; appearance:none; background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%238895a7' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e"); background-repeat:no-repeat; background-position:left 1rem center; background-size:14px; padding-right:3rem; }
  .form-helper { font-size:.85rem; color:#8895a7; margin-top:.35rem; line-height:1.4; }
  .form-label.required::after { content:'*'; color:#f56565; margin-right:.3rem; }
  @media (max-width: 768px){ .form-card{padding:1.5rem} .form-actions{flex-direction:column} .btn-save,.btn-cancel{width:100%; justify-content:center} }
  .hint{font-size:.85rem;color:#7f8c9a;margin-top:.35rem}
</style>

<div class="form-header">
  <h1 class="form-title">
    <?= $row ? 'Edit' : 'Add New' ?> <?= htmlspecialchars($def['singular'] ?? $def['title']) ?>
  </h1>
  <p class="form-subtitle">
    <?= $row ? 'Update the information below to modify this entry' : 'Fill in the details to create a new entry' ?>
  </p>
</div>

<?php if (!empty($error)): ?>
  <div style="background:#fdecea;border:1px solid #f5c2c7;color:#842029;padding:12px 14px;border-radius:8px;margin-bottom:16px;">
    <?= htmlspecialchars($error) ?>
  </div>
<?php endif; ?>

<form method="post" class="form-card" enctype="multipart/form-data">
  <?php foreach ($def['fields'] as $name => $meta):
    if (!empty($meta['auto'])) continue;
    $label    = $meta['label'] ?? $name;
    $type     = $meta['type']  ?? 'text';
    $val      = $row[$name]    ?? '';
    $required = !empty($meta['required']);
    $nullable = !empty($meta['nullable']);
    $optionsDynamic = $meta['options_dynamic'] ?? [];
    $optionsStatic  = $meta['options'] ?? [];
    $optionsAll     = !empty($optionsStatic) ? $optionsStatic : $optionsDynamic;
  ?>
    <div class="form-group">
      <label class="form-label <?= $required ? 'required' : '' ?>"><?= htmlspecialchars($label) ?></label>

      <?php if ($type === 'textarea'): ?>

        <textarea name="<?= htmlspecialchars($name) ?>" class="form-control" rows="5"
          placeholder="Enter <?= htmlspecialchars(strtolower($label)) ?>..." <?= $required ? 'required' : '' ?>><?= htmlspecialchars((string)$val) ?></textarea>

      <?php elseif ($type === 'bool'): ?>

        <select name="<?= htmlspecialchars($name) ?>" class="form-select boolean-select">
          <option value="1" <?= ((string)$val==='1' || $val===1) ? 'selected' : '' ?>>Active</option>
          <option value="0" <?= ((string)$val==='0' || $val===0 || $val==='') ? 'selected' : '' ?>>Inactive</option>
        </select>

      <?php elseif ($type === 'select'): ?>

        <select name="<?= htmlspecialchars($name) ?>" class="form-select">
          <?php if ($nullable): ?><option value="">— None —</option><?php endif; ?>
          <?php if (empty($optionsAll)): ?>
            <option value="" disabled>— No options —</option>
          <?php else: ?>
            <?php foreach ($optionsAll as $v => $t): ?>
              <option value="<?= htmlspecialchars((string)$v) ?>" <?= ((string)$val === (string)$v) ? 'selected' : '' ?>>
                <?= htmlspecialchars((string)$t) ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>

      <?php elseif ($type === 'select_or_upload'): ?>

        <?php $inputName = $meta['upload']['input_name'] ?? ($name . '_file'); ?>
        <select
          name="<?= htmlspecialchars($name) ?>"
          class="form-select mb-2 js-select-or-upload"
          data-peer-file="<?= htmlspecialchars($inputName) ?>">
          <option value="">— Select existing —</option>
          <?php foreach ($optionsDynamic as $v => $t): ?>
            <option value="<?= htmlspecialchars((string)$v) ?>" <?= ((string)$val === (string)$v) ? 'selected' : '' ?>>
              <?= htmlspecialchars((string)$t) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <div class="hint">Or upload a new image:</div>
        <input
          type="file"
          name="<?= htmlspecialchars($inputName) ?>"
          class="form-control js-upload-or-select"
          data-peer-select="<?= htmlspecialchars($name) ?>"
          accept="image/*">

        <?php if (!empty($val)): ?>
          <div class="hint">Current ID: <?= htmlspecialchars((string)$val) ?></div>
        <?php endif; ?>

      <?php elseif ($type === 'date'): ?>

        <?php
          // Use existing value, otherwise default from config (e.g. date('Y-m-d'))
          $dateVal = $val ?: ($meta['default'] ?? '');
        ?>
        <input
          type="date"
          name="<?= htmlspecialchars($name) ?>"
          value="<?= htmlspecialchars((string)$dateVal) ?>"
          class="form-control"
          <?= $required ? 'required' : '' ?>>

      <?php elseif ($type === 'file'): ?>

        <input
          type="file"
          name="<?= htmlspecialchars($name) ?>"
          class="form-control"
          accept="<?= htmlspecialchars($meta['accept'] ?? 'image/*') ?>">
        <?php if (!empty($meta['helper'])): ?>
          <div class="form-helper"><?= htmlspecialchars($meta['helper']) ?></div>
        <?php endif; ?>

      <?php else: ?>

        <input type="text" name="<?= htmlspecialchars($name) ?>" value="<?= htmlspecialchars((string)$val) ?>"
          class="form-control" placeholder="Enter <?= htmlspecialchars(strtolower($label)) ?>..." <?= $required ? 'required' : '' ?>>

      <?php endif; ?>

      <?php if (!empty($meta['helper'])): ?>
        <div class="form-helper"><?= htmlspecialchars($meta['helper']) ?></div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <div class="form-actions">
    <button type="submit" class="btn-save"><?= $row ? 'Update Entry' : 'Create Entry' ?></button>
    <a class="btn-cancel" href="/admin/<?= htmlspecialchars($resource) ?>">Cancel</a>
  </div>
</form>

<script>
(function(){
  // toggle select vs upload for select_or_upload
  document.querySelectorAll('.js-select-or-upload').forEach(function(sel){
    sel.addEventListener('change', function(){
      var fileName = this.getAttribute('data-peer-file');
      var file = document.querySelector('input[name="'+fileName+'"]');
      if (!file) return;

      if (this.value) {
        file.value = '';
        file.disabled = true;
        file.classList.add('disabled');
      } else {
        file.disabled = false;
        file.classList.remove('disabled');
      }
    });
    sel.dispatchEvent(new Event('change'));
  });

  // toggle upload vs select for select_or_upload
  document.querySelectorAll('.js-upload-or-select').forEach(function(inp){
    inp.addEventListener('change', function(){
      var selName = this.getAttribute('data-peer-select');
      var sel = document.querySelector('select[name="'+selName+'"]');
      if (!sel) return;

      if (this.files && this.files.length > 0) {
        sel.value = '';
        sel.disabled = true;
        sel.classList.add('disabled');
      } else {
        sel.disabled = false;
        sel.classList.remove('disabled');
      }
    });
    inp.dispatchEvent(new Event('change'));
  });
})();
</script>
