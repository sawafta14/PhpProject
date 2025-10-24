<link rel="stylesheet" href="/assets/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  body { background: #f5f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
  .dashboard-container { max-width: 1200px; margin: 0 auto; padding: 2rem 1rem; }
  .page-title { font-size: 2rem; font-weight: 600; color: #2d3748; margin-bottom: 2rem; }
  .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
  .stat-card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); transition: all 0.2s ease; }
  .stat-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.12); transform: translateY(-2px); }
  .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1rem; }
  .stat-label { color: #718096; font-size: 0.875rem; margin-bottom: 0.5rem; }
  .stat-value { color: #2d3748; font-size: 2rem; font-weight: 600; }
  .management-card { background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
  .section-title { font-size: 1.25rem; font-weight: 600; color: #2d3748; margin-bottom: 1.5rem; }
  .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 0.75rem; }
  .menu-link { display: flex; align-items: center; padding: 1rem; border-radius: 8px; background: #f7fafc; color: #4a5568; text-decoration: none; transition: all 0.2s ease; border: 1px solid transparent; }
  .menu-link:hover { background: #edf2f7; color: #2d3748; border-color: #e2e8f0; transform: translateX(4px); }
  .menu-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 0.75rem; font-size: 1rem; background: white; color: #667eea; }
  .menu-text { font-size: 0.95rem; font-weight: 500; }
</style>

<div class="dashboard-container">
  <h1 class="page-title">Dashboard</h1>


  <div class="stats-grid">
    <?php
    $icons = [
      'services'         => ['fa-cogs',       '#eef2ff', '#667eea'],
      'news_posts'       => ['fa-newspaper',  '#fef3e7', '#f59e0b'],
      'pages'            => ['fa-file-alt',   '#e0f7fa', '#0ea5e9'],
      'server_plans'     => ['fa-server',     '#f3e8ff', '#a855f7'],
      'settings'         => ['fa-sliders-h',  '#e6fffa', '#14b8a6'],
      'media'            => ['fa-images',     '#fff7ed', '#ea580c'],
      'menu_items'       => ['fa-bars',       '#f0fdfa', '#0d9488'],
      'hero_slides'      => ['fa-photo-film', '#faf5ff', '#8b5cf6'],
      'categories'       => ['fa-folder',     '#fefce8', '#ca8a04'],
      'post_categories'  => ['fa-link',       '#eff6ff', '#2563eb'],
      'contact_messages' => ['fa-envelope',   '#fef2f2', '#dc2626'],
      'users'            => ['fa-users',      '#e0f2fe', '#0284c7'],
      'roles'            => ['fa-user-tag',   '#f5f3ff', '#7c3aed'],
      'user_roles'       => ['fa-user-shield','#f1f5f9', '#475569'],
    ];

    foreach ($stats as $key => $count):
      $icon = $icons[$key][0] ?? 'fa-database';
      $bg   = $icons[$key][1] ?? '#f9fafb';
      $clr  = $icons[$key][2] ?? '#475569';
      $label = ucwords(str_replace('_',' ', $key));
    ?>
      <div class="stat-card">
        <div class="stat-icon" style="background: <?= $bg ?>; color: <?= $clr ?>;">
          <i class="fas <?= $icon ?>"></i>
        </div>
        <div class="stat-label"><?= htmlspecialchars($label) ?></div>
        <div class="stat-value"><?= (int)$count ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- ========== قسم الإدارة ========== -->
  <div class="management-card">
    <h2 class="section-title">Management</h2>
    <div class="menu-grid">
      <a class="menu-link" href="/admin/settings"><div class="menu-icon"><i class="fas fa-sliders-h"></i></div><span class="menu-text">Settings</span></a>
      <a class="menu-link" href="/admin/media"><div class="menu-icon"><i class="fas fa-images"></i></div><span class="menu-text">Media</span></a>
      <a class="menu-link" href="/admin/menu_items"><div class="menu-icon"><i class="fas fa-bars"></i></div><span class="menu-text">Menu Items</span></a>
      <a class="menu-link" href="/admin/pages"><div class="menu-icon"><i class="fas fa-file-alt"></i></div><span class="menu-text">Pages</span></a>
      <a class="menu-link" href="/admin/hero_slides"><div class="menu-icon"><i class="fas fa-images"></i></div><span class="menu-text">Hero Slider</span></a>
      <a class="menu-link" href="/admin/categories"><div class="menu-icon"><i class="fas fa-folder"></i></div><span class="menu-text">Categories</span></a>
      <a class="menu-link" href="/admin/services"><div class="menu-icon"><i class="fas fa-cogs"></i></div><span class="menu-text">Services</span></a>
      <a class="menu-link" href="/admin/server_plans"><div class="menu-icon"><i class="fas fa-server"></i></div><span class="menu-text">Server Plans</span></a>
      <a class="menu-link" href="/admin/news_posts"><div class="menu-icon"><i class="fas fa-newspaper"></i></div><span class="menu-text">News</span></a>
      <a class="menu-link" href="/admin/post_categories"><div class="menu-icon"><i class="fas fa-link"></i></div><span class="menu-text">Link News to Categories</span></a>
      <a class="menu-link" href="/admin/contact_messages"><div class="menu-icon"><i class="fas fa-envelope"></i></div><span class="menu-text">Contact Messages</span></a>
      <a class="menu-link" href="/admin/users"><div class="menu-icon"><i class="fas fa-users"></i></div><span class="menu-text">Users</span></a>
      <a class="menu-link" href="/admin/roles"><div class="menu-icon"><i class="fas fa-user-tag"></i></div><span class="menu-text">Roles</span></a>
      <a class="menu-link" href="/admin/user_roles"><div class="menu-icon"><i class="fas fa-user-shield"></i></div><span class="menu-text">User Permissions</span></a>
    </div>
  </div>
</div>
