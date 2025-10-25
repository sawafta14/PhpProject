<style>
  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.8rem;
    flex-wrap: wrap;
    gap: 1rem;
  }
  
  .page-title {
    font-size: 1.6rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
    letter-spacing: -0.01em;
  }
  
  .btn-add {
    background: #4a90e2;
    color: white;
    border: none;
    padding: 0.7rem 1.5rem;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.93rem;
  }
  
  .btn-add:hover {
    background: #357abd;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(74, 144, 226, 0.25);
    color: white;
  }

  .btn-add:active {
    transform: translateY(0);
  }
  
  .table-card {
    background: white;
    border-radius: 12px;
    padding: 0;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    border: 1px solid #e4e7eb;
    overflow: hidden;
  }
  
  .data-table {
    width: 100%;
    margin: 0;
  }
  
  .data-table thead {
    background: #f5f7fa;
    border-bottom: 1px solid #e4e7eb;
  }
  
  .data-table thead th {
    padding: 0.9rem 1.2rem;
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border: none;
  }
  
  .data-table tbody tr {
    border-bottom: 1px solid #e4e7eb;
    transition: background 0.2s ease;
  }
  
  .data-table tbody tr:hover {
    background: #fafbfc;
  }
  
  .data-table tbody tr:last-child {
    border-bottom: none;
  }
  
  .data-table tbody td {
    padding: 0.9rem 1.2rem;
    color: #5a6c7d;
    font-size: 0.93rem;
    vertical-align: middle;
    border: none;
  }
  
  .actions-cell {
    display: flex;
    gap: 0.5rem;
    align-items: center;
  }
  
  .btn-edit {
    background: #f0f4f8;
    color: #4a90e2;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
  }
  
  .btn-edit:hover {
    background: #4a90e2;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(74, 144, 226, 0.2);
  }

  .btn-edit:active {
    transform: translateY(0);
  }
  
  .btn-delete {
    background: #fff5f5;
    color: #e74c3c;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
  }
  
  .btn-delete:hover {
    background: #e74c3c;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(231, 76, 60, 0.2);
  }

  .btn-delete:active {
    transform: translateY(0);
  }
  
  .empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #8895a7;
  }
  
  .empty-state-icon {
    font-size: 2.5rem;
    margin-bottom: 0.8rem;
    opacity: 0.5;
  }

  .empty-state p {
    margin: 0;
    font-size: 0.95rem;
  }

  /* Table info row */
  .table-info {
    padding: 1rem 1.2rem;
    background: #fafbfc;
    border-bottom: 1px solid #e4e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.88rem;
    color: #7f8c9a;
  }

  .table-info .record-count {
    font-weight: 500;
  }

  /* Status badges */
  .badge {
    display: inline-block;
    padding: 0.25rem 0.6rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
  }

  .badge-active {
    background: #d4edda;
    color: #155724;
  }

  .badge-inactive {
    background: #f8d7da;
    color: #721c24;
  }

  /* Truncate long text */
  .text-truncate {
    max-width: 250px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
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

    .table-card {
      border-radius: 8px;
    }

    .data-table thead th,
    .data-table tbody td {
      padding: 0.7rem 0.8rem;
      font-size: 0.85rem;
    }
    
    .actions-cell {
      flex-direction: column;
      width: 100%;
      gap: 0.4rem;
    }
    
    .btn-edit, .btn-delete {
      width: 100%;
      justify-content: center;
      font-size: 0.82rem;
    }

    .table-info {
      flex-direction: column;
      gap: 0.5rem;
      text-align: center;
    }
  }

  /* Search box styling (if needed) */
  .search-box {
    margin-bottom: 1.5rem;
  }

  .search-input {
    width: 100%;
    max-width: 350px;
    padding: 0.7rem 1rem 0.7rem 2.5rem;
    border: 1.5px solid #e4e7eb;
    border-radius: 6px;
    font-size: 0.93rem;
    transition: all 0.25s ease;
    background: #fafbfc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%238895a7' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'/%3E%3C/svg%3E") no-repeat 0.8rem center;
  }

  .search-input:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
    outline: none;
    background-color: #fff;
  }

  .search-input::placeholder {
    color: #8895a7;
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
  <?php if (!empty($rows)): ?>
    <div class="table-info">
      <span class="record-count">
        <strong><?= count($rows) ?></strong> <?= count($rows) === 1 ? 'record' : 'records' ?>
      </span>
      <span class="last-updated">
        Last updated: <?= date('M d, Y') ?>
      </span>
    </div>
  <?php endif; ?>
  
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
                <p>No records found. Click "Add New" to create your first entry.</p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <?php foreach ($def['list'] as $col): 
                $value = $r[$col] ?? '';
                $fieldType = $def['fields'][$col]['type'] ?? 'text';
              ?>
                <td>
                  <?php if ($fieldType === 'bool'): ?>
                    <span class="badge <?= $value ? 'badge-active' : 'badge-inactive' ?>">
                      <?= $value ? 'Active' : 'Inactive' ?>
                    </span>
                  <?php else: ?>
                    <span class="text-truncate" title="<?= htmlspecialchars((string)$value) ?>">
                      <?= htmlspecialchars((string)$value) ?>
                    </span>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
              <td>
                <div class="actions-cell">
                  <a class="btn-edit" href="/admin/<?= htmlspecialchars($resource) ?>/edit/<?= (int)$r[$def['pk'] ?? 'id'] ?>">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
                    </svg>
                    Edit
                  </a>
                  <a class="btn-delete" href="/admin/<?= htmlspecialchars($resource) ?>/delete/<?= (int)$r[$def['pk'] ?? 'id'] ?>" onclick="return confirm('Are you sure you want to delete this record? This action cannot be undone.')">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                      <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                    </svg>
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