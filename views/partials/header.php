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
  /* Modern Navbar Styles */
  .modern-navbar {
    background: rgba(26, 26, 46, 0.95);
    backdrop-filter: blur(10px);
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
    padding: 1rem 0;
    transition: all 0.3s ease;
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 1px solid rgba(102, 126, 234, 0.1);
  }

  .modern-navbar.scrolled {
    background: rgba(26, 26, 46, 0.98);
    padding: 0.5rem 0;
    box-shadow: 0 5px 30px rgba(0, 0, 0, 0.2);
  }

  .modern-navbar .navbar-brand {
    font-size: 1.75rem;
    font-weight: 800;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    transition: all 0.3s ease;
    position: relative;
    padding: 0.5rem 1rem;
  }

  .modern-navbar .navbar-brand::before {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    transition: width 0.3s ease;
    border-radius: 2px;
  }

  .modern-navbar .navbar-brand:hover::before {
    width: 100%;
  }

  .modern-navbar .navbar-brand:hover {
    transform: scale(1.05);
  }

  /* Nav Links */
  .modern-navbar .nav-link {
    color: rgba(255, 255, 255, 0.9);
    font-weight: 600;
    padding: 0.75rem 1.25rem;
    margin: 0 0.25rem;
    border-radius: 8px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }

  .modern-navbar .nav-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.2), transparent);
    transition: left 0.5s ease;
  }

  .modern-navbar .nav-link:hover::before {
    left: 100%;
  }

  .modern-navbar .nav-link:hover {
    color: #fff;
    background: rgba(102, 126, 234, 0.15);
    transform: translateY(-2px);
  }

  .modern-navbar .nav-link.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
  }

  /* Dropdown Menu */
  .modern-navbar .dropdown-menu {
    background: rgba(26, 26, 46, 0.98);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    padding: 0.75rem 0;
    margin-top: 0.5rem;
    min-width: 220px;
    animation: dropdownFadeIn 0.3s ease;
  }

  @keyframes dropdownFadeIn {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .modern-navbar .dropdown-item {
    color: rgba(255, 255, 255, 0.9);
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }

  .modern-navbar .dropdown-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    width: 3px;
    height: 0;
    background: linear-gradient(180deg, #667eea, #764ba2);
    transition: height 0.3s ease;
  }

  .modern-navbar .dropdown-item:hover::before {
    height: 100%;
  }

  .modern-navbar .dropdown-item:hover {
    background: rgba(102, 126, 234, 0.15);
    color: #fff;
    padding-right: 1.75rem;
  }

  .modern-navbar .dropdown-item:active {
    background: rgba(102, 126, 234, 0.25);
  }

  /* Auth Buttons */
  .modern-navbar .btn-auth {
    padding: 0.6rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    margin-right: 0.5rem;
    border: 2px solid transparent;
  }

  .modern-navbar .btn-login {
    background: transparent;
    border-color: #667eea;
    color: #667eea;
  }

  .modern-navbar .btn-login:hover {
    background: #667eea;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
  }

  .modern-navbar .btn-logout {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border: none;
  }

  .modern-navbar .btn-logout:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.5);
  }

  .modern-navbar .btn-admin {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: #fff;
    border: none;
  }

  .modern-navbar .btn-admin:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(240, 147, 251, 0.5);
  }

  /* Navbar Toggler */
  .modern-navbar .navbar-toggler {
    border: 2px solid rgba(102, 126, 234, 0.5);
    border-radius: 8px;
    padding: 0.5rem 0.75rem;
    transition: all 0.3s ease;
  }

  .modern-navbar .navbar-toggler:hover {
    border-color: #667eea;
    background: rgba(102, 126, 234, 0.1);
  }

  .modern-navbar .navbar-toggler:focus {
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.25);
  }

  .modern-navbar .navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(102, 126, 234, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
  }

  /* Dropdown Toggle Arrow */
  .modern-navbar .dropdown-toggle::after {
    margin-right: 0.5rem;
    transition: transform 0.3s ease;
  }

  .modern-navbar .dropdown-toggle[aria-expanded="true"]::after {
    transform: rotate(180deg);
  }

  /* Badge for Admin */
  .admin-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: #fff;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    margin-right: 0.5rem;
    animation: pulse 2s ease-in-out infinite;
  }

  @keyframes pulse {
    0%, 100% {
      box-shadow: 0 0 0 0 rgba(240, 147, 251, 0.7);
    }
    50% {
      box-shadow: 0 0 0 8px rgba(240, 147, 251, 0);
    }
  }

  /* Responsive */
  @media (max-width: 991px) {
    .modern-navbar .navbar-collapse {
      background: rgba(26, 26, 46, 0.98);
      margin-top: 1rem;
      padding: 1rem;
      border-radius: 12px;
      border: 1px solid rgba(102, 126, 234, 0.2);
    }

    .modern-navbar .nav-link {
      margin: 0.25rem 0;
    }

    .modern-navbar .dropdown-menu {
      background: rgba(40, 40, 60, 0.98);
      border: none;
      margin-right: 1rem;
    }

    .modern-navbar .btn-auth {
      width: 100%;
      margin: 0.25rem 0;
    }
  }

  /* Smooth Animations */
  @media (prefers-reduced-motion: reduce) {
    .modern-navbar,
    .modern-navbar * {
      animation: none !important;
      transition: none !important;
    }
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark modern-navbar">
  <div class="container">
    <a class="navbar-brand" href="/">
      <i class="fas fa-bolt me-2"></i>TechCo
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
              <span class="admin-badge">Admin</span>
              <i class="fas fa-shield-halved me-1"></i> admin
            </a>
          </li>
        <?php endif; ?>

        <?php if (Auth::check()): ?>
          <li class="nav-item">
            <a class="nav-link btn-auth btn-logout" href="/logout">
              <i class="fas fa-sign-out-alt me-1"></i> logout
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link btn-auth btn-login" href="/login">
              <i class="fas fa-sign-in-alt me-1"></i> login
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<script>
// Add scroll effect to navbar
window.addEventListener('scroll', function() {
  const navbar = document.querySelector('.modern-navbar');
  if (window.scrollY > 50) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
});

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
  const dropdowns = document.querySelectorAll('.dropdown-menu.show');
  dropdowns.forEach(function(dropdown) {
    if (!dropdown.parentElement.contains(event.target)) {
      const toggle = dropdown.previousElementSibling;
      if (toggle) {
        toggle.click();
      }
    }
  });
});

// Active link detection
const currentPath = window.location.pathname;
document.querySelectorAll('.modern-navbar .nav-link').forEach(function(link) {
  if (link.getAttribute('href') === currentPath) {
    link.classList.add('active');
  }
});
</script>