<style>
  .form-header {
    margin-bottom: 2rem;
  }
  
  .form-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.5rem;
  }
  
  .form-subtitle {
    color: #718096;
    font-size: 0.95rem;
  }
  
  .form-card {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
  }
  
  .form-group {
    margin-bottom: 1.5rem;
  }
  
  .form-label {
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
  }
  
  .form-control, .form-select {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 0.75rem;
    font-size: 0.95rem;
    transition: all 0.2s ease;
  }
  
  .form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    outline: none;
  }
  
  .form-control:hover, .form-select:hover {
    border-color: #cbd5e0;
  }
  
  .form-actions {
    display: flex;
    gap: 0.75rem;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid #e2e8f0;
  }
  
  .btn-save {
    background: #667eea;
    color: white;
    border: none;
    padding: 0.75rem 2rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.2s ease;
  }
  
  .btn-save:hover {
    background: #5568d3;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
  }
  
  .btn-cancel {
    background: #f7fafc;
    color: #4a5568;
    border: 1px solid #e2e8f0;
    padding: 0.75rem 2rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
  }
  
  .btn-cancel:hover {
    background: #edf2f7;
    color: #2d3748;
    border-color: #cbd5e0;
  }
  
  textarea.form-control {
    resize: vertical;
    min-height: 120px;
  }
  
  .boolean-select {
    cursor: pointer;
  }
  
  .boolean-select option {
    padding: 0.5rem;
  }
</style>

<div class="form-header">
  <h1 class="form-title">
    <?= $row ? 'Edit' : 'Add New' ?> <?= htmlspecialchars($def['singular'] ?? $def['title']) ?>
  </h1>
  <p class="form-subtitle">
    <?= $row ? 'Update the information below' : 'Fill in the details to create a new entry' ?>
  </p>
</div>

<form method="post" class="form-card">
  <?php foreach ($def['fields'] as $name => $meta):
    if (!empty($meta['auto'])) continue;
    $label = $meta['label'] ?? $name;
    $type  = $meta['type'] ?? 'text';
    $val   = $row[$name] ?? '';
  ?>
    <div class="form-group">
      <label class="form-label"><?= htmlspecialchars($label) ?></label>
      <?php if ($type === 'textarea'): ?>
        <textarea 
          name="<?= htmlspecialchars($name) ?>" 
          class="form-control" 
          rows="5"
          placeholder="Enter <?= htmlspecialchars(strtolower($label)) ?>..."
        ><?= htmlspecialchars((string)$val) ?></textarea>
      <?php elseif ($type === 'bool'): ?>
        <select name="<?= htmlspecialchars($name) ?>" class="form-select boolean-select">
          <option value="1" <?= ((string)$val==='1')?'selected':'' ?>>Active</option>
          <option value="0" <?= ((string)$val==='0')?'selected':'' ?>>Inactive</option>
        </select>
      <?php else: ?>
        <input 
          type="<?= htmlspecialchars($type) ?>" 
          name="<?= htmlspecialchars($name) ?>" 
          value="<?= htmlspecialchars((string)$val) ?>" 
          class="form-control"
          placeholder="Enter <?= htmlspecialchars(strtolower($label)) ?>..."
        >
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <div class="form-actions">
    <button type="submit" class="btn-save">
      <?= $row ? 'Update' : 'Create' ?>
    </button>
    <a class="btn-cancel" href="/admin/<?= htmlspecialchars($resource) ?>">
      Cancel
    </a>
  </div>
</form>