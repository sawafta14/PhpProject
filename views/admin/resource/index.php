<style>
  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
  }
  
  .page-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #2d3748;
    margin: 0;
  }
  
  .btn-add {
    background: #667eea;
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .btn-add:hover {
    background: #5568d3;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    color: white;
  }
  
  .table-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    overflow: hidden;
  }
  
  .data-table {
    width: 100%;
    margin: 0;
  }
  
  .data-table thead {
    background: #f7fafc;
    border-bottom: 2px solid #e2e8f0;
  }
  
  .data-table thead th {
    padding: 1rem;
    font-weight: 600;
    color: #4a5568;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
  }
  
  .data-table tbody tr {
    border-bottom: 1px solid #e2e8f0;
    transition: background 0.2s ease;
  }
  
  .data-table tbody tr:hover {
    background: #f7fafc;
  }
  
  .data-table tbody tr:last-child {
    border-bottom: none;
  }
  
  .data-table tbody td {
    padding: 1rem;
    color: #4a5568;
    font-size: 0.95rem;
    vertical-align: middle;
    border: none;
  }
  
  .actions-cell {
    display: flex;
    gap: 0.5rem;
    align-items: center;
  }
  
  .btn-edit {
    background: #eef2ff;
    color: #667eea;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
  }
  
  .btn-edit:hover {
    background: #667eea;
    color: white;
    transform: translateY(-1px);
  }
  
  .btn-delete {
    background: #fff5f5;
    color: #e53e3e;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
  }
  
  .btn-delete:hover {
    background: #e53e3e;
    color: white;
    transform: translateY(-1px);
  }
  
  .empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #718096;
  }
  
  .empty-state-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
  }
  
  @media (max-width: 768px) {
    .page-header {
      flex-direction: column;
      align-items: stretch;
    }
    
    .btn-add {
      justify-content: center;
      width: 100%;
    }
    
    .actions-cell {
      flex-direction: column;
      width: 100%;
    }
    
    .btn-edit, .btn-delete {
      width: 100%;
      justify-content: center;
    }
  }
</style>

<div class="page-header">
  <h1 class="page-title"><?= htmlspecialchars($def['title']) ?></h1>
  <a class="btn-add" href="/admin/<?= htmlspecialchars($resource) ?>/create">
    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
      <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
    </svg>
    Add New
  </a>
</div>

<div class="table-card">
  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <?php foreach ($def['list'] as $col): ?>
            <th><?= htmlspecialchars($def['fields'][$col]['label'] ?? $col) ?></th>
          <?php endforeach; ?>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
          <tr>
            <td colspan="<?= count($def['list']) + 1 ?>">
              <div class="empty-state">
                <div class="empty-state-icon">📋</div>
                <p>No records found</p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <?php foreach ($def['list'] as $col): ?>
                <td><?= htmlspecialchars((string)($r[$col] ?? '')) ?></td>
              <?php endforeach; ?>
              <td>
                <div class="actions-cell">
                  <a class="btn-edit" href="/admin/<?= htmlspecialchars($resource) ?>/edit/<?= (int)$r[$def['pk'] ?? 'id'] ?>">
                    Edit
                  </a>
                  <a class="btn-delete" href="/admin/<?= htmlspecialchars($resource) ?>/delete/<?= (int)$r[$def['pk'] ?? 'id'] ?>" onclick="return confirm('Are you sure you want to delete this record?')">
                    Delete
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>