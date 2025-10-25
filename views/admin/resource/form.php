<style>
  .form-header {
    margin-bottom: 1.8rem;
  }
  
  .form-title {
    font-size: 1.6rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.4rem;
    letter-spacing: -0.01em;
  }
  
  .form-subtitle {
    color: #7f8c9a;
    font-size: 0.93rem;
    line-height: 1.5;
  }
  
  .form-card {
    background: white;
    border-radius: 12px;
    padding: 1.8rem;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    border: 1px solid #e4e7eb;
  }
  
  .form-group {
    margin-bottom: 1.3rem;
  }
  
  .form-label {
    font-weight: 500;
    color: #2c3e50;
    margin-bottom: 0.5rem;
    font-size: 0.93rem;
    display: block;
  }
  
  .form-control, .form-select {
    border: 1.5px solid #e4e7eb;
    border-radius: 6px;
    padding: 0.7rem 1rem;
    font-size: 0.93rem;
    transition: all 0.25s ease;
    width: 100%;
    background: #fafbfc;
    color: #2c3e50;
  }
  
  .form-control:focus, .form-select:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
    outline: none;
    background: #fff;
  }
  
  .form-control:hover, .form-select:hover {
    border-color: #cbd5e0;
    background: #fff;
  }

  .form-control::placeholder {
    color: #8895a7;
  }
  
  .form-actions {
    display: flex;
    gap: 0.7rem;
    margin-top: 1.8rem;
    padding-top: 1.8rem;
    border-top: 1px solid #e4e7eb;
  }
  
  .btn-save {
    background: #4a90e2;
    color: white;
    border: none;
    padding: 0.7rem 1.8rem;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.25s ease;
    cursor: pointer;
    font-size: 0.93rem;
  }
  
  .btn-save:hover {
    background: #357abd;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(74, 144, 226, 0.25);
  }

  .btn-save:active {
    transform: translateY(0);
  }
  
  .btn-cancel {
    background: #fff;
    color: #5a6c7d;
    border: 1.5px solid #e4e7eb;
    padding: 0.7rem 1.8rem;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    cursor: pointer;
    font-size: 0.93rem;
  }
  
  .btn-cancel:hover {
    background: #f5f7fa;
    color: #2c3e50;
    border-color: #cbd5e0;
    transform: translateY(-1px);
  }

  .btn-cancel:active {
    transform: translateY(0);
  }
  
  textarea.form-control {
    resize: vertical;
    min-height: 110px;
    line-height: 1.6;
    font-family: inherit;
  }
  
  .boolean-select {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%238895a7' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: left 1rem center;
    background-size: 14px;
    padding-right: 3rem;
  }
  
  .boolean-select option {
    padding: 0.5rem;
  }

  /* Input validation styles */
  .form-control:invalid:not(:placeholder-shown) {
    border-color: #f56565;
  }

  .form-control:valid:not(:placeholder-shown) {
    border-color: #48bb78;
  }

  /* Focus within form group */
  .form-group:focus-within .form-label {
    color: #4a90e2;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .form-card {
      padding: 1.5rem;
    }

    .form-actions {
      flex-direction: column;
    }

    .btn-save,
    .btn-cancel {
      width: 100%;
      justify-content: center;
    }
  }

  /* Helper text style */
  .form-helper {
    font-size: 0.85rem;
    color: #8895a7;
    margin-top: 0.3rem;
    line-height: 1.4;
  }

  /* Required field indicator */
  .form-label.required::after {
    content: '*';
    color: #f56565;
    margin-right: 0.3rem;
  }
</style>

<div class="form-header">
  <h1 class="form-title">
    <?= $row ? 'Edit' : 'Add New' ?> <?= htmlspecialchars($def['singular'] ?? $def['title']) ?>
  </h1>
  <p class="form-subtitle">
    <?= $row ? 'Update the information below to modify this entry' : 'Fill in the details to create a new entry' ?>
  </p>
</div>

<form method="post" class="form-card">
  <?php foreach ($def['fields'] as $name => $meta):
    if (!empty($meta['auto'])) continue;
    $label = $meta['label'] ?? $name;
    $type  = $meta['type'] ?? 'text';
    $val   = $row[$name] ?? '';
    $required = !empty($meta['required']);
  ?>
    <div class="form-group">
      <label class="form-label <?= $required ? 'required' : '' ?>">
        <?= htmlspecialchars($label) ?>
      </label>
      <?php if ($type === 'textarea'): ?>
        <textarea 
          name="<?= htmlspecialchars($name) ?>" 
          class="form-control" 
          rows="5"
          placeholder="Enter <?= htmlspecialchars(strtolower($label)) ?>..."
          <?= $required ? 'required' : '' ?>
        ><?= htmlspecialchars((string)$val) ?></textarea>
      <?php elseif ($type === 'bool'): ?>
        <select name="<?= htmlspecialchars($name) ?>" class="form-select boolean-select">
          <option value="1" <?= ((string)$val==='1' || $val===1)?'selected':'' ?>>
            <i class="fas fa-check-circle"></i> Active
          </option>
          <option value="0" <?= ((string)$val==='0' || $val===0 || $val==='')?'selected':'' ?>>
            <i class="fas fa-times-circle"></i> Inactive
          </option>
        </select>
      <?php else: ?>
        <input 
          type="<?= htmlspecialchars($type) ?>" 
          name="<?= htmlspecialchars($name) ?>" 
          value="<?= htmlspecialchars((string)$val) ?>" 
          class="form-control"
          placeholder="Enter <?= htmlspecialchars(strtolower($label)) ?>..."
          <?= $required ? 'required' : '' ?>
        >
      <?php endif; ?>
      <?php if (!empty($meta['helper'])): ?>
        <div class="form-helper"><?= htmlspecialchars($meta['helper']) ?></div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <div class="form-actions">
    <button type="submit" class="btn-save">
      <i class="fas fa-<?= $row ? 'save' : 'plus' ?> me-2"></i>
      <?= $row ? 'Update Entry' : 'Create Entry' ?>
    </button>
    <a class="btn-cancel" href="/admin/<?= htmlspecialchars($resource) ?>">
      <i class="fas fa-times me-2"></i>
      Cancel
    </a>
  </div>
</form>