<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Admin Panel</title>
  
  <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    :root {
      --primary-color: #4a90e2;
      --primary-dark: #357abd;
      --primary-light: #6ba3e8;
      --dark-color: #2c3e50;
      --text-color: #5a6c7d;
      --light-text: #8895a7;
      --lighter-bg: #f5f7fa;
      --border-color: #e4e7eb;
      --card-bg: #ffffff;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      background: var(--lighter-bg);
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      line-height: 1.6;
      color: var(--text-color);
    }
    
    /* Dashboard Header */
    .dashboard-header {
      background: linear-gradient(135deg, #5a9fd4 0%, #6ba3e8 100%);
      color: white;
      padding: 2rem 0;
      margin-bottom: 2rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }
    
    .dashboard-header-content {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .page-title {
      font-size: 2rem;
      font-weight: 600;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }
    
    .page-title i {
      font-size: 1.8rem;
    }
    
    .header-actions {
      display: flex;
      gap: 0.8rem;
    }
    
    .header-btn {
      background: rgba(255, 255, 255, 0.2);
      color: white;
      border: 1px solid rgba(255, 255, 255, 0.3);
      padding: 0.6rem 1.2rem;
      border-radius: 8px;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 500;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .header-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: translateY(-1px);
      color: white;
    }
    
    /* Container */
    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1rem 3rem;
    }
    
    /* Stats Grid */
    .stats-section {
      margin-bottom: 2.5rem;
    }
    
    .section-header {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      margin-bottom: 1.5rem;
      padding-bottom: 0.8rem;
      border-bottom: 2px solid var(--border-color);
    }
    
    .section-header i {
      color: var(--primary-color);
      font-size: 1.3rem;
    }
    
    .section-header h2 {
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--dark-color);
      margin: 0;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.3rem;
    }
    
    .stat-card {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
      transition: all 0.25s ease;
      border: 1px solid var(--border-color);
      position: relative;
      overflow: hidden;
    }
    
    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
      background: var(--stat-color);
      opacity: 0;
      transition: opacity 0.25s ease;
    }
    
    .stat-card:hover {
      box-shadow: 0 4px 12px rgba(74, 144, 226, 0.12);
      transform: translateY(-3px);
      border-color: var(--primary-light);
    }
    
    .stat-card:hover::before {
      opacity: 1;
    }
    
    .stat-icon {
      width: 52px;
      height: 52px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 1rem;
      transition: transform 0.25s ease;
    }
    
    .stat-card:hover .stat-icon {
      transform: scale(1.1) rotate(5deg);
    }
    
    .stat-label {
      color: var(--light-text);
      font-size: 0.9rem;
      margin-bottom: 0.5rem;
      font-weight: 500;
    }
    
    .stat-value {
      color: var(--dark-color);
      font-size: 2.2rem;
      font-weight: 700;
      line-height: 1;
    }
    
    /* Management Section */
    .management-card {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
      border: 1px solid var(--border-color);
    }
    
    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 0.9rem;
    }
    
    .menu-link {
      display: flex;
      align-items: center;
      padding: 1.1rem 1.2rem;
      border-radius: 10px;
      background: var(--lighter-bg);
      color: var(--text-color);
      text-decoration: none;
      transition: all 0.2s ease;
      border: 1px solid transparent;
      position: relative;
      overflow: hidden;
    }
    
    .menu-link::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      width: 3px;
      height: 100%;
      background: var(--primary-color);
      transform: scaleY(0);
      transition: transform 0.2s ease;
    }
    
    .menu-link:hover {
      background: white;
      color: var(--dark-color);
      border-color: var(--primary-light);
      transform: translateX(5px);
      box-shadow: 0 2px 8px rgba(74, 144, 226, 0.1);
    }
    
    .menu-link:hover::before {
      transform: scaleY(1);
    }
    
    .menu-icon {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1rem;
      font-size: 1.1rem;
      background: white;
      color: var(--primary-color);
      flex-shrink: 0;
      transition: all 0.2s ease;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }
    
    .menu-link:hover .menu-icon {
      transform: scale(1.1) rotate(-5deg);
      box-shadow: 0 2px 6px rgba(74, 144, 226, 0.15);
    }
    
    .menu-text {
      font-size: 0.95rem;
      font-weight: 500;
    }
    
    .menu-badge {
      margin-left: auto;
      background: var(--primary-color);
      color: white;
      padding: 0.25rem 0.6rem;
      border-radius: 12px;
      font-size: 0.75rem;
      font-weight: 600;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .dashboard-header-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
      }
      
      .page-title {
        font-size: 1.6rem;
      }
      
      .header-actions {
        width: 100%;
        justify-content: center;
      }
      
      .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
      }
      
      .menu-grid {
        grid-template-columns: 1fr;
      }
    }
    
    /* Animation */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .stat-card {
      animation: fadeInUp 0.4s ease-out backwards;
    }
    
    .stat-card:nth-child(1) { animation-delay: 0.05s; }
    .stat-card:nth-child(2) { animation-delay: 0.1s; }
    .stat-card:nth-child(3) { animation-delay: 0.15s; }
    .stat-card:nth-child(4) { animation-delay: 0.2s; }
    .stat-card:nth-child(5) { animation-delay: 0.25s; }
    .stat-card:nth-child(6) { animation-delay: 0.3s; }
    
    /* Smooth Scrolling */
    html {
      scroll-behavior: smooth;
    }
    
    /* Selection Color */
    ::selection {
      background: var(--primary-light);
      color: white;
    }
  </style>
</head>
<body>

<!-- Dashboard Header -->
<div class="dashboard-header">
  <div class="dashboard-header-content">
    <h1 class="page-title">
      <i class="fas fa-chart-line"></i>
      Dashboard
    </h1>
    <div class="header-actions">
      <a href="/" class="header-btn" target="_blank">
        <i class="fas fa-eye"></i>
        View Site
      </a>
      <a href="/admin/logout" class="header-btn">
        <i class="fas fa-sign-out-alt"></i>
        Logout
      </a>
    </div>
  </div>
</div>

<!-- Dashboard Container -->
<div class="dashboard-container">
  
  <!-- Statistics Section -->
  <div class="stats-section">
    <div class="section-header">
      <i class="fas fa-chart-pie"></i>
      <h2>Overview Statistics</h2>
    </div>
    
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
        <div class="stat-card" style="--stat-color: <?= $clr ?>;">
          <div class="stat-icon" style="background: <?= $bg ?>; color: <?= $clr ?>;">
            <i class="fas <?= $icon ?>"></i>
          </div>
          <div class="stat-label"><?= htmlspecialchars($label) ?></div>
          <div class="stat-value"><?= (int)$count ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Management Section -->
  <div class="stats-section">
    <div class="section-header">
      <i class="fas fa-tasks"></i>
      <h2>Quick Management</h2>
    </div>
    
    <div class="management-card">
      <div class="menu-grid">
        <a class="menu-link" href="/admin/settings">
          <div class="menu-icon"><i class="fas fa-sliders-h"></i></div>
          <span class="menu-text">Settings</span>
        </a>
        
        <a class="menu-link" href="/admin/media">
          <div class="menu-icon"><i class="fas fa-images"></i></div>
          <span class="menu-text">Media Library</span>
        </a>
        
        <a class="menu-link" href="/admin/menu_items">
          <div class="menu-icon"><i class="fas fa-bars"></i></div>
          <span class="menu-text">Menu Items</span>
        </a>
        
        <a class="menu-link" href="/admin/pages">
          <div class="menu-icon"><i class="fas fa-file-alt"></i></div>
          <span class="menu-text">Pages</span>
        </a>
        
        <a class="menu-link" href="/admin/hero_slides">
          <div class="menu-icon"><i class="fas fa-photo-film"></i></div>
          <span class="menu-text">Hero Slider</span>
        </a>
        
        <a class="menu-link" href="/admin/categories">
          <div class="menu-icon"><i class="fas fa-folder"></i></div>
          <span class="menu-text">Categories</span>
        </a>
        
        <a class="menu-link" href="/admin/services">
          <div class="menu-icon"><i class="fas fa-cogs"></i></div>
          <span class="menu-text">Services</span>
        </a>
        
        <a class="menu-link" href="/admin/server_plans">
          <div class="menu-icon"><i class="fas fa-server"></i></div>
          <span class="menu-text">Server Plans</span>
        </a>
        
        <a class="menu-link" href="/admin/news_posts">
          <div class="menu-icon"><i class="fas fa-newspaper"></i></div>
          <span class="menu-text">News Articles</span>
        </a>
        
        <a class="menu-link" href="/admin/post_categories">
          <div class="menu-icon"><i class="fas fa-link"></i></div>
          <span class="menu-text">Link News to Categories</span>
        </a>
        
        <a class="menu-link" href="/admin/contact_messages">
          <div class="menu-icon"><i class="fas fa-envelope"></i></div>
          <span class="menu-text">Contact Messages</span>
          <?php if (!empty($stats['contact_messages']) && $stats['contact_messages'] > 0): ?>
            <span class="menu-badge"><?= (int)$stats['contact_messages'] ?></span>
          <?php endif; ?>
        </a>
        
        <a class="menu-link" href="/admin/users">
          <div class="menu-icon"><i class="fas fa-users"></i></div>
          <span class="menu-text">Users</span>
        </a>
        
        <a class="menu-link" href="/admin/roles">
          <div class="menu-icon"><i class="fas fa-user-tag"></i></div>
          <span class="menu-text">Roles</span>
        </a>
        
        <a class="menu-link" href="/admin/user_roles">
          <div class="menu-icon"><i class="fas fa-user-shield"></i></div>
          <span class="menu-text">User Permissions</span>
        </a>
      </div>
    </div>
  </div>                 

</div>

</body>
</html>