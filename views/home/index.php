<?php /* Home View - Soft & Eye-Friendly */ ?>

<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($settings['company_name'] ?? 'TechCo'); ?> - Your Technology Partner</title>
  <meta name="description" content="Professional hosting and technology solutions for your business">
  
  <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
<style>
  :root { 
    --primary-color: #4a90e2;
    --primary-dark: #357abd;
    --primary-light: #6ba3e8;
    --secondary-color: #7f8c9a;
    --accent-color: #5dade2;
    --success-color: #52c41a;
    --dark-color: #2c3e50;
    --text-color: #5a6c7d;
    --light-text: #8895a7;
    --light-bg: #fafbfc;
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
    color: var(--text-color); 
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    overflow-x: hidden;
    background: #fff;
    line-height: 1.7;
    font-size: 15px;
  }

  /* Hero Section - Soft & Calming */
  .hero-section {
    background: linear-gradient(135deg, #5a9fd4 0%, #6ba3e8 100%);
    color: #fff;
    padding: 90px 0 110px;
    position: relative;
    overflow: hidden;
  }
  
  .hero-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 30% 40%, rgba(255, 255, 255, 0.1) 0%, transparent 60%);
    opacity: 0.7;
  }

  .hero-section::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 60px;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80"><path fill="%23ffffff" d="M0,40L48,38C96,36,192,32,288,34C384,36,480,44,576,46C672,48,768,44,864,40C960,36,1056,32,1152,34C1248,36,1344,44,1392,48L1440,52L1440,80L0,80Z"></path></svg>') no-repeat bottom;
    background-size: cover;
  }

  .hero-content {
    position: relative;
    z-index: 1;
  }

  .hero-title {
    font-size: 2.8rem;
    font-weight: 600;
    margin-bottom: 1.3rem;
    animation: fadeInUp 0.7s ease-out;
    line-height: 1.3;
    letter-spacing: -0.01em;
  }

  .hero-subtitle {
    font-size: 1.1rem;
    margin-bottom: 2.2rem;
    opacity: 0.92;
    animation: fadeInUp 0.7s ease-out 0.15s both;
    line-height: 1.7;
    max-width: 580px;
  }

  .hero-buttons {
    animation: fadeInUp 0.7s ease-out 0.3s both;
    display: flex;
    gap: 0.9rem;
    flex-wrap: wrap;
  }

  .hero-buttons .btn {
    padding: 12px 28px;
    font-size: 0.95rem;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.25s ease;
  }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .hero-illustration img {
    animation: gentleFloat 10s ease-in-out infinite;
    filter: drop-shadow(0 10px 25px rgba(0, 0, 0, 0.1));
  }

  @keyframes gentleFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
  }

  /* Section Styles */
  section {
    padding: 75px 0;
    position: relative;
  }

  .section-title {
    font-size: 2.1rem;
    font-weight: 600;
    margin-bottom: 0.8rem;
    color: var(--dark-color);
    letter-spacing: -0.01em;
  }

  .section-title::after {
    content: '';
    display: block;
    width: 50px;
    height: 3px;
    background: var(--primary-color);
    margin-top: 0.9rem;
    border-radius: 2px;
  }

  .section-subtitle {
    color: var(--light-text);
    font-size: 1rem;
    margin-bottom: 3.5rem;
    max-width: 560px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
  }

  /* Services Section */
  .services-section {
    background: var(--lighter-bg);
  }

  .service-card {
    border: 1px solid var(--border-color);
    border-radius: 12px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    transition: all 0.25s ease;
    height: 100%;
    overflow: hidden;
    background: var(--card-bg);
    position: relative;
  }

  .service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(74, 144, 226, 0.08);
    border-color: var(--primary-light);
  }

  .service-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #fff;
    margin: 0 auto 1.3rem;
    transition: transform 0.25s ease;
  }

  .service-card:hover .service-icon {
    transform: scale(1.08);
  }

  .service-card .card-title {
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 0.9rem;
    font-size: 1.15rem;
  }

  .service-card .card-text {
    line-height: 1.7;
    margin-bottom: 1.3rem;
    color: var(--text-color);
    font-size: 0.95rem;
  }

  /* Plans Section */
  .plans-section {
    background: #fff;
  }

  .plan-card {
    border: 1px solid var(--border-color);
    border-radius: 12px;
    transition: all 0.25s ease;
    height: 100%;
    background: var(--card-bg);
    overflow: hidden;
    position: relative;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
  }

  .plan-card:hover {
    border-color: var(--primary-color);
    box-shadow: 0 8px 20px rgba(74, 144, 226, 0.1);
    transform: translateY(-5px);
  }

  .plan-card.featured {
    border-color: var(--primary-color);
    background: linear-gradient(180deg, #f6f9fc 0%, #fff 100%);
    box-shadow: 0 4px 12px rgba(74, 144, 226, 0.12);
  }

  .plan-badge {
    position: absolute;
    top: 16px;
    right: 16px;
    background: var(--primary-color);
    color: #fff;
    padding: 5px 14px;
    border-radius: 16px;
    font-size: 0.75rem;
    font-weight: 500;
    z-index: 1;
  }

  .plan-price {
    font-size: 2.5rem;
    font-weight: 600;
    color: var(--dark-color);
  }

  .plan-features {
    list-style: none;
    padding: 0;
  }

  .plan-features li {
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
    transition: padding-left 0.2s ease;
    color: var(--text-color);
    font-size: 0.95rem;
  }

  .plan-features li:hover {
    padding-left: 4px;
  }

  .plan-features li:last-child {
    border-bottom: none;
  }

  .plan-features i {
    color: var(--success-color);
    margin-left: 8px;
    font-size: 0.9rem;
  }

  /* News Section */
  .news-section {
    background: var(--lighter-bg);
  }

  .news-card {
    border: 1px solid var(--border-color);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    transition: all 0.25s ease;
    height: 100%;
    background: var(--card-bg);
  }

  .news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.06);
    border-color: var(--primary-light);
  }

  .news-image {
    height: 180px;
    object-fit: cover;
    width: 100%;
    transition: transform 0.4s ease;
  }

  .news-card:hover .news-image {
    transform: scale(1.04);
  }

  .news-date {
    font-size: 0.85rem;
    color: var(--light-text);
    font-weight: 400;
  }

  .news-card .card-title {
    font-weight: 600;
    color: var(--dark-color);
    transition: color 0.25s ease;
    font-size: 1.08rem;
  }

  .news-card:hover .card-title {
    color: var(--primary-color);
  }

  /* CTA Section */
  .cta-section {
    background: linear-gradient(135deg, #5a9fd4 0%, #6ba3e8 100%);
    color: #fff;
    padding: 65px 0;
    margin: 70px 0;
    border-radius: 16px;
    position: relative;
    overflow: hidden;
  }

  .cta-section::before {
    content: '';
    position: absolute;
    top: -30%;
    right: -12%;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.06);
    border-radius: 50%;
  }

  .cta-content {
    position: relative;
    z-index: 1;
  }

  /* Buttons */
  .btn {
    padding: 11px 26px;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.25s ease;
    border: none;
    font-size: 0.93rem;
  }

  .btn-primary {
    background: var(--primary-color);
    color: #fff;
  }

  .btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(74, 144, 226, 0.2);
  }

  .btn-outline-primary {
    border: 1.5px solid var(--primary-color);
    color: var(--primary-color);
    background: transparent;
  }

  .btn-outline-primary:hover {
    background: var(--primary-color);
    color: #fff;
    transform: translateY(-1px);
  }

  .btn-light {
    background: #fff;
    color: var(--primary-color);
  }

  .btn-light:hover {
    background: #fafbfc;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
  }

  .btn-outline-light {
    border: 1.5px solid rgba(255, 255, 255, 0.8);
    color: #fff;
    background: transparent;
  }

  .btn-outline-light:hover {
    background: rgba(255, 255, 255, 0.15);
    border-color: #fff;
    transform: translateY(-1px);
  }

  /* Responsive */
  @media (max-width: 768px) {
    .hero-title { font-size: 2rem; }
    .section-title { font-size: 1.75rem; }
    .hero-section { padding: 60px 0 80px; }
    section { padding: 50px 0; }
    .plan-card.featured { transform: none; }
    .hero-buttons { flex-direction: column; width: 100%; }
    .hero-buttons .btn { width: 100%; }
  }

  /* Smooth Scrolling */
  html { scroll-behavior: smooth; }

  /* Selection Color */
  ::selection {
    background: var(--primary-light);
    color: #fff;
  }

  /* Better Typography */
  h1, h2, h3, h4, h5, h6 {
    font-weight: 600;
    color: var(--dark-color);
  }

  p {
    line-height: 1.7;
  }

  /* Focus States */
  a:focus, button:focus, .btn:focus {
    outline: 2px solid var(--primary-light);
    outline-offset: 2px;
  }

  /* Smooth Card Backgrounds */
  .card-body {
    padding: 1.8rem;
  }
</style>
</head>
<body>

<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 hero-content">
        <h1 class="hero-title">Powerful Hosting Solutions</h1>
        <p class="hero-subtitle">Fast, secure, and reliable hosting for your business. Get started today with our premium services and experience the difference.</p>
        <div class="hero-buttons">
          <a href="/services" class="btn btn-light btn-lg">
            <i class="fas fa-rocket me-2"></i>Our Services
          </a>
          <a href="/server-plans" class="btn btn-outline-light btn-lg">
            <i class="fas fa-server me-2"></i>View Plans
          </a>
        </div>
      </div>
    <div class="col-lg-6 text-center d-none d-lg-block">
  <div class="hero-illustration">
    <div style="font-size: 280px; color: rgba(255,255,255,0.3);">
      <i class="fas fa-server"></i>
    </div>
  </div>
</div>
    </div>
  </div>
</section>

<?php if (!empty($services)): ?>
<section class="services-section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Our Services</h2>
      <p class="section-subtitle">Comprehensive solutions tailored to your needs</p>
    </div>
    <div class="row g-4">
      <?php foreach (array_slice($services, 0, 6) as $service): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card service-card">
          <div class="card-body text-center">
            <div class="service-icon">
              <i class="<?= htmlspecialchars($service['icon'] ?? 'fas fa-cog') ?>"></i>
            </div>
            <h4 class="card-title"><?= htmlspecialchars($service['title']) ?></h4>
            <p class="card-text"><?= htmlspecialchars($service['summary'] ?? '') ?></p>
            <a href="/service/<?= htmlspecialchars($service['slug']) ?>" class="btn btn-primary btn-sm mt-2">
              Learn More <i class="fas fa-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="/services" class="btn btn-outline-primary btn-lg">
        View All Services <i class="fas fa-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($server_plans)): ?>
<section class="plans-section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Hosting Plans</h2>
      <p class="section-subtitle">Choose the perfect plan for your project</p>
    </div>
    <div class="row g-4">
      <?php foreach (array_slice($server_plans, 0, 3) as $plan): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card plan-card <?= $plan['is_featured'] ? 'featured' : '' ?> position-relative">
          <?php if (!empty($plan['is_featured'])): ?><span class="plan-badge">Most Popular</span><?php endif; ?>
          <div class="card-body text-center">
            <h3 class="card-title mb-3"><?= htmlspecialchars($plan['name']) ?></h3>
            <div class="plan-price mb-1">$<?= number_format((float)$plan['price'], 2) ?></div>
            <p class="text-muted mb-4">/ <?= htmlspecialchars($plan['period']) ?></p>
            <ul class="plan-features text-start">
              <?php if (!empty($plan['cpu'])): ?><li><i class="fas fa-check-circle"></i> <?= htmlspecialchars($plan['cpu']) ?></li><?php endif; ?>
              <?php if (!empty($plan['ram'])): ?><li><i class="fas fa-check-circle"></i> <?= htmlspecialchars($plan['ram']) ?> RAM</li><?php endif; ?>
              <?php if (!empty($plan['storage'])): ?><li><i class="fas fa-check-circle"></i> <?= htmlspecialchars($plan['storage']) ?> Storage</li><?php endif; ?>
              <?php if (!empty($plan['bandwidth'])): ?><li><i class="fas fa-check-circle"></i> <?= htmlspecialchars($plan['bandwidth']) ?> Bandwidth</li><?php endif; ?>
              <?php if (!empty($plan['features'])):
                $features = array_slice(array_filter(array_map('trim', explode("\n", (string)$plan['features']))), 0, 3);
                foreach ($features as $f): ?>
                  <li><i class="fas fa-check-circle"></i> <?= htmlspecialchars($f) ?></li>
              <?php endforeach; endif; ?>
            </ul>
            <a href="/server-plans" class="btn btn-primary w-100 mt-3">
              Get Started <i class="fas fa-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="/server-plans" class="btn btn-outline-primary btn-lg">
        View All Plans <i class="fas fa-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($news)): ?>
<section class="news-section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Latest News</h2>
      <p class="section-subtitle">Stay updated with our latest articles and insights</p>
    </div>
    <div class="row g-4">
      <?php foreach ($news as $article): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card news-card h-100">
          <?php if (!empty($article['cover_image_path'])): ?>
            <img src="<?= htmlspecialchars($article['cover_image_path']) ?>" class="news-image" alt="<?= htmlspecialchars($article['title']) ?>">
          <?php else: ?>
            <div class="news-image bg-light d-flex align-items-center justify-content-center">
              <i class="fas fa-newspaper fa-2x text-muted"></i>
            </div>
          <?php endif; ?>
          <div class="card-body d-flex flex-column">
            <p class="news-date mb-2">
              <i class="far fa-calendar me-1"></i>
              <?= !empty($article['published_at']) ? date('M d, Y', strtotime($article['published_at'])) : '' ?>
            </p>
            <h5 class="card-title"><?= htmlspecialchars($article['title']) ?></h5>
            <p class="card-text">
              <?= htmlspecialchars(mb_strimwidth((string)($article['summary'] ?? ''), 0, 95, '...')) ?>
            </p>
            <div class="mt-auto">
              <a href="/news/<?= htmlspecialchars($article['slug']) ?>" class="btn btn-outline-primary btn-sm">
                Read More <i class="fas fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="/news" class="btn btn-outline-primary btn-lg">
        View All News <i class="fas fa-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<div class="container">
  <section class="cta-section">
    <div class="cta-content text-center px-4">
      <h2 class="display-6 fw-bold mb-3">Need a Custom Solution?</h2>
      <p class="lead mb-4 opacity-90">Tell us what you need and we'll craft the perfect plan for you.</p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="/contact" class="btn btn-light btn-lg">
          <i class="fas fa-envelope me-2"></i>Contact Us
        </a>
        <a href="/services" class="btn btn-outline-light btn-lg">
          <i class="fas fa-info-circle me-2"></i>Learn More
        </a>
      </div>
    </div>
  </section>
</div>

</body>
</html>