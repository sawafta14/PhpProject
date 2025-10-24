<?php /* Home View - Enhanced */ ?>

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
    --primary-color: #667eea; 
    --secondary-color: #d6b5f7ff; 
    --accent-color: #f093fb;
    --dark-color: #1a1a2e; 
    --light-color: #f8f9fa;
    --card-shadow: 0 10px 40px rgba(102, 126, 234, 0.15);
  }
  
  * { margin: 0; padding: 0; box-sizing: border-box; }
  
  body { 
    color: var(--dark-color); 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    overflow-x: hidden;
    background: #fff;
  }

  /* Hero Section - Enhanced */
  .hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    color: #fff;
    padding: 120px 0 140px;
    position: relative;
    overflow: hidden;
  }
  
  .hero-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background: 
      radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
      radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    animation: pulse 15s ease-in-out infinite;
  }

  @keyframes pulse {
    0%, 100% { opacity: 0.5; }
    50% { opacity: 1; }
  }

  .hero-section::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 100px;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120"><path fill="%23ffffff" d="M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,48C672,43,768,53,864,64C960,75,1056,85,1152,80C1248,75,1344,53,1392,42.7L1440,32L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path></svg>') no-repeat bottom;
    background-size: cover;
  }

  .hero-content {
    position: relative;
    z-index: 1;
  }

  .hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    animation: fadeInUp 0.8s ease-out;
    text-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
    line-height: 1.2;
  }

  .hero-subtitle {
    font-size: 1.25rem;
    margin-bottom: 2.5rem;
    opacity: 0.95;
    animation: fadeInUp 0.8s ease-out 0.2s both;
    line-height: 1.6;
  }

  .hero-buttons {
    animation: fadeInUp 0.8s ease-out 0.4s both;
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
  }

  .hero-buttons .btn {
    padding: 14px 35px;
    font-size: 1.05rem;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* Floating Animation for Hero Illustration */
  .hero-illustration img {
    animation: float 6s ease-in-out infinite;
    filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.2));
  }

  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
  }

  /* Section Styles */
  section {
    padding: 100px 0;
    position: relative;
  }

  .section-title {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 1rem;
    position: relative;
    display: inline-block;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .section-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 80px;
    height: 5px;
    background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
    border-radius: 10px;
  }

  .section-subtitle {
    color: var(--secondary-color);
    font-size: 1.15rem;
    margin-bottom: 4rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
  }

  /* Services Section */
  .services-section {
    background: linear-gradient(180deg, #fff 0%, #f8f9ff 100%);
  }

  .service-card {
    border: none;
    border-radius: 20px;
    box-shadow: var(--card-shadow);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    height: 100%;
    overflow: hidden;
    background: #fff;
    position: relative;
  }

  .service-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
    transform: scaleX(0);
    transition: transform 0.4s ease;
  }

  .service-card:hover::before {
    transform: scaleX(1);
  }

  .service-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 20px 60px rgba(102, 126, 234, 0.25);
  }

  .service-icon {
    width: 90px;
    height: 90px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    color: #fff;
    margin: 0 auto 1.5rem;
    position: relative;
    transition: all 0.4s ease;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
  }

  .service-card:hover .service-icon {
    transform: rotate(360deg) scale(1.1);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
  }

  .service-card .card-title {
    font-weight: 700;
    color: var(--dark-color);
    margin-bottom: 1rem;
  }

  .service-card .card-text {
    line-height: 1.7;
    margin-bottom: 1.5rem;
  }

  /* Plans Section */
  .plans-section {
    background: linear-gradient(180deg, #f8f9ff 0%, #fff 100%);
  }

  .plan-card {
    border: 2px solid #e9ecef;
    border-radius: 25px;
    transition: all 0.4s ease;
    height: 100%;
    background: #fff;
    overflow: hidden;
    position: relative;
  }

  .plan-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(102, 126, 234, 0.1), transparent);
    transform: rotate(45deg);
    transition: all 0.6s ease;
  }

  .plan-card:hover::before {
    left: 100%;
  }

  .plan-card:hover {
    border-color: var(--primary-color);
    box-shadow: 0 20px 60px rgba(13, 110, 253, 0.2);
    transform: translateY(-10px) scale(1.03);
  }

  .plan-card.featured {
    border-color: var(--primary-color);
    background: linear-gradient(180deg, #f8f9ff 0%, #fff 100%);
    box-shadow: 0 15px 50px rgba(102, 126, 234, 0.2);
    transform: scale(1.05);
  }

  .plan-badge {
    position: absolute;
    top: -15px;
    right: 30px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: #fff;
    padding: 8px 25px;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 700;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    z-index: 1;
  }

  .plan-price {
    font-size: 3rem;
    font-weight: 800;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .plan-features {
    list-style: none;
    padding: 0;
  }

  .plan-features li {
    padding: 1rem 0;
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.3s ease;
    position: relative;
    padding-right: 30px;
  }

  .plan-features li:hover {
    padding-right: 35px;
    color: var(--primary-color);
  }

  .plan-features li:last-child {
    border-bottom: none;
  }

  .plan-features i {
    color: #28a745;
    margin-left: 10px;
    font-size: 1.1rem;
  }

  /* News Section */
  .news-section {
    background: #fff;
  }

  .news-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    transition: all 0.4s ease;
    height: 100%;
    background: #fff;
  }

  .news-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 60px rgba(102, 126, 234, 0.2);
  }

  .news-image {
    height: 220px;
    object-fit: cover;
    width: 100%;
    transition: transform 0.4s ease;
  }

  .news-card:hover .news-image {
    transform: scale(1.1);
  }

  .news-date {
    font-size: 0.9rem;
    color: var(--secondary-color);
    font-weight: 600;
  }

  .news-card .card-title {
    font-weight: 700;
    color: var(--dark-color);
    transition: color 0.3s ease;
  }

  .news-card:hover .card-title {
    color: var(--primary-color);
  }

  /* CTA Section */
  .cta-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    color: #fff;
    padding: 100px 0;
    margin: 100px 0;
    border-radius: 30px;
    position: relative;
    overflow: hidden;
  }

  .cta-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 8s ease-in-out infinite;
  }

  .cta-section::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 10s ease-in-out infinite reverse;
  }

  .cta-content {
    position: relative;
    z-index: 1;
  }

  /* Buttons */
  .btn {
    padding: 14px 35px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    position: relative;
    overflow: hidden;
  }

  .btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
  }

  .btn:hover::before {
    width: 300px;
    height: 300px;
  }

  .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
  }

  .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.5);
  }

  .btn-outline-primary {
    border: 2px solid var(--primary-color);
    color: var(--primary-color);
    background: transparent;
  }

  .btn-outline-primary:hover {
    background: var(--primary-color);
    color: #fff;
    transform: translateY(-3px);
  }

  .btn-light {
    background: #fff;
    color: var(--primary-color);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  }

  .btn-light:hover {
    background: #f8f9fa;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
  }

  .btn-outline-light {
    border: 2px solid #fff;
    color: #fff;
    background: transparent;
  }

  .btn-outline-light:hover {
    background: #fff;
    color: var(--primary-color);
  }

  /* Responsive */
  @media (max-width: 768px) {
    .hero-title { font-size: 2.5rem; }
    .section-title { font-size: 2rem; }
    .hero-section { padding: 80px 0 100px; }
    section { padding: 60px 0; }
    .plan-card.featured { transform: scale(1); }
    .hero-buttons { flex-direction: column; width: 100%; }
    .hero-buttons .btn { width: 100%; }
  }

  /* Smooth Scrolling */
  html { scroll-behavior: smooth; }

  /* Selection Color */
  ::selection {
    background: var(--primary-color);
    color: #fff;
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
          <img src="/assets/img/hero-illustration.svg" alt="Hero" class="img-fluid" style="max-width: 500px;">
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
          <div class="card-body text-center p-4">
            <div class="service-icon">
              <i class="<?= htmlspecialchars($service['icon'] ?? 'fas fa-cog') ?>"></i>
            </div>
            <h4 class="card-title mb-3"><?= htmlspecialchars($service['title']) ?></h4>
            <p class="card-text text-muted"><?= htmlspecialchars($service['summary'] ?? '') ?></p>
            <a href="/service/<?= htmlspecialchars($service['slug']) ?>" class="btn btn-primary btn-sm mt-3">
              Learn More <i class="fas fa-arrow-right ms-2"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5">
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
          <div class="card-body text-center p-4">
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
            <a href="/server-plans" class="btn btn-primary w-100 mt-4">
              Get Started <i class="fas fa-arrow-right ms-2"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5">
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
              <i class="fas fa-newspaper fa-3x text-muted"></i>
            </div>
          <?php endif; ?>
          <div class="card-body d-flex flex-column">
            <p class="news-date mb-2">
              <i class="far fa-calendar me-2"></i>
              <?= !empty($article['published_at']) ? date('M d, Y', strtotime($article['published_at'])) : '' ?>
            </p>
            <h5 class="card-title"><?= htmlspecialchars($article['title']) ?></h5>
            <p class="card-text text-muted">
              <?= htmlspecialchars(mb_strimwidth((string)($article['summary'] ?? ''), 0, 100, '...')) ?>
            </p>
            <div class="mt-auto">
              <a href="/news/<?= htmlspecialchars($article['slug']) ?>" class="btn btn-outline-primary btn-sm">
                Read More <i class="fas fa-arrow-right ms-2"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5">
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
      <h2 class="display-5 fw-bold mb-3">Need a Custom Solution?</h2>
      <p class="lead mb-4">Tell us what you need and we'll craft the perfect plan for you.</p>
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