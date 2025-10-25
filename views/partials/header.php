<?php
use App\Models\DB;
use App\Models\Auth;

$pdo = DB::pdo();
$root = $pdo->query("
  SELECT * FROM menu_items
  WHERE menu_key='header' AND parent_id IS NULL AND is_active=1
  ORDER BY sort_order, id
")->fetchAll();

$childStmt = $pdo->prepare("
  SELECT * FROM menu_items
  WHERE parent_id=? AND is_active=1
  ORDER BY sort_order, id
");
function menu_children_exec(PDOStatement $st, int $pid): array {
    $st->execute([$pid]);
    return $st->fetchAll();
}
?>

<style>
  /* Soft Navbar Styles */
  .modern-navbar {
    background: #ffffff;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
    padding: 0.8rem 0;
    transition: all 0.3s ease;
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 1px solid #e4e7eb;
  }

  .modern-navbar.scrolled {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  }

  .modern-navbar .navbar-brand {
    font-size: 1.5rem;
    font-weight: 600;
    color: #2c3e50;
    transition: all 0.25s ease;
    padding: 0.4rem 0.8rem;
    letter-spacing: -0.01em;
  }

  .modern-navbar .navbar-brand:hover {
    color: #4a90e2;
    transform: translateX(2px);
  }

  .modern-navbar .navbar-brand i {
    color: #4a90e2;
    margin-left: 0.4rem;
  }

  /* Nav Links */
  .modern-navbar .nav-link {
    color: #5a6c7d;
    font-weight: 500;
    padding: 0.6rem 1rem;
    margin: 0 0.15rem;
    border-radius: 6px;
    transition: all 0.25s ease;
    font-size: 0.95rem;
  }

  .modern-navbar .nav-link:hover {
    color: #2c3e50;
    background: #f5f7fa;
  }

  .modern-navbar .nav-link.active {
    background: #f0f4f8;
    color: #4a90e2;
    font-weight: 600;
  }

  /* Dropdown Menu */
  .modern-navbar .dropdown-menu {
    background: #ffffff;
    border: 1px solid #e4e7eb;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    padding: 0.5rem 0;
    margin-top: 0.4rem;
    min-width: 200px;
  }

  .modern-navbar .dropdown-item {
    color: #5a6c7d;
    padding: 0.6rem 1.2rem;
    font-weight: 500;
    transition: all 0.2s ease;
    font-size: 0.93rem;
  }

  .modern-navbar .dropdown-item i {
    color: #8895a7;
    font-size: 0.85rem;
    transition: transform 0.2s ease;
  }

  .modern-navbar .dropdown-item:hover {
    background: #f5f7fa;
    color: #4a90e2;
    padding-right: 1.4rem;
  }

  .modern-navbar .dropdown-item:hover i {
    transform: translateX(-2px);
    color: #4a90e2;
  }

  .modern-navbar .dropdown-item:active {
    background: #f0f4f8;
  }

  /* Auth Buttons */
  .modern-navbar .btn-auth {
    padding: 0.55rem 1.3rem;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.25s ease;
    margin-right: 0.4rem;
    font-size: 0.93rem;
  }

  .modern-navbar .btn-login {
    background: transparent;
    border: 1.5px solid #4a90e2;
    color: #4a90e2;
  }

  .modern-navbar .btn-login:hover {
    background: #4a90e2;
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(74, 144, 226, 0.25);
  }

  .modern-navbar .btn-logout {
    background: #4a90e2;
    color: #fff;
    border: none;
  }

  .modern-navbar .btn-logout:hover {
    background: #357abd;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(74, 144, 226, 0.3);
  }

  .modern-navbar .btn-admin {
    background: #5dade2;
    color: #fff;
    border: none;
  }

  .modern-navbar .btn-admin:hover {
    background: #4a90e2;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(93, 173, 226, 0.3);
  }

  /* Navbar Toggler */
  .modern-navbar .navbar-toggler {
    border: 1.5px solid #cbd5e0;
    border-radius: 6px;
    padding: 0.4rem 0.6rem;
    transition: all 0.25s ease;
  }

  .modern-navbar .navbar-toggler:hover {
    border-color: #4a90e2;
    background: #f5f7fa;
  }

  .modern-navbar .navbar-toggler:focus {
    box-shadow: 0 0 0 2px rgba(74, 144, 226, 0.2);
  }

  .modern-navbar .navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(90, 108, 125, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
  }

  /* Dropdown Toggle Arrow */
  .modern-navbar .dropdown-toggle::after {
    margin-right: 0.4rem;
    transition: transform 0.25s ease;
    border-top-color: #8895a7;
  }

  .modern-navbar .dropdown-toggle[aria-expanded="true"]::after {
    transform: rotate(180deg);
  }

  /* Badge for Admin */
  .admin-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    background: #5dade2;
    color: #fff;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-left: 0.4rem;
  }

  /* Responsive */
  @media (max-width: 991px) {
    .modern-navbar .navbar-collapse {
      background: #fafbfc;
      margin-top: 0.8rem;
      padding: 0.8rem;
      border-radius: 8px;
      border: 1px solid #e4e7eb;
    }

    .modern-navbar .nav-link {
      margin: 0.2rem 0;
    }

    .modern-navbar .dropdown-menu {
      background: #f5f7fa;
      border: none;
      margin-right: 0.8rem;
      box-shadow: none;
    }

    .modern-navbar .btn-auth {
      width: 100%;
      margin: 0.2rem 0;
    }
  }

  /* Icon sizes */
  .modern-navbar .nav-link i,
  .modern-navbar .btn-auth i {
    font-size: 0.9rem;
  }

  /* Smooth transitions */
  .modern-navbar * {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }
</style>

<nav class="navbar navbar-expand-lg modern-navbar">
  <div class="container">
    <a class="navbar-brand" href="/">
      <i class="fas fa-cube"></i>
      TechCo
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <?php foreach ($root as $item): 
          $kids = menu_children_exec($childStmt, (int)$item['id']);
          if ($kids): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="<?= htmlspecialchars($item['url']) ?>" 
                 role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= htmlspecialchars($item['title']) ?>
              </a>
              <ul class="dropdown-menu">
                <?php foreach ($kids as $c): ?>
                  <li>
                    <a class="dropdown-item" href="<?= htmlspecialchars($c['url']) ?>">
                      <i class="fas fa-angle-left me-2"></i>
                      <?= htmlspecialchars($c['title']) ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="<?= htmlspecialchars($item['url']) ?>">
                <?= htmlspecialchars($item['title']) ?>
              </a>
            </li>
          <?php endif; 
        endforeach; ?>

        <?php if (Auth::isAdmin()): ?>
          <li class="nav-item">
            <a class="nav-link btn-auth btn-admin" href="/admin">
              <i class="fas fa-shield-halved me-1"></i> 
              Admin
              <span class="admin-badge">Panel</span>
            </a>
          </li>
        <?php endif; ?>

        <?php if (Auth::check()): ?>
          <li class="nav-item">
            <a class="nav-link btn-auth btn-logout" href="/logout">
              <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link btn-auth btn-login" href="/login">
              <i class="fas fa-sign-in-alt me-1"></i> Login
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<script>
// Add scroll effect to navbar
let lastScrollTop = 0;
window.addEventListener('scroll', function() {
  const navbar = document.querySelector('.modern-navbar');
  const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
  
  if (scrollTop > 20) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
  
  lastScrollTop = scrollTop;
});

// Active link detection
const currentPath = window.location.pathname;
document.querySelectorAll('.modern-navbar .nav-link').forEach(function(link) {
  const href = link.getAttribute('href');
  if (href === currentPath || (href !== '/' && currentPath.startsWith(href))) {
    link.classList.add('active');
  }
});

// Close mobile menu when clicking a link
document.querySelectorAll('.modern-navbar .nav-link').forEach(function(link) {
  link.addEventListener('click', function() {
    const navbar = document.querySelector('.navbar-collapse');
    if (navbar.classList.contains('show')) {
      const toggler = document.querySelector('.navbar-toggler');
      toggler.click();
    }
  });
});
</script>