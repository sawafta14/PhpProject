<!doctype html>
<?php
  $isRtl = (isset($dir) && strtolower($dir) === 'rtl');
  $lang  = $isRtl ? 'ar' : 'en';
?>
<html lang="<?= $lang ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= htmlspecialchars($settings['meta_title'] ?? ($settings['company_name'] ?? 'TechCo') . ' - Your Technology Partner') ?></title>
  <meta name="description" content="<?= htmlspecialchars($settings['meta_description'] ?? 'Professional hosting and technology solutions for your business') ?>">

  <link rel="stylesheet" href="<?= $isRtl ? '/assets/css/bootstrap.rtl.min.css' : '/assets/css/bootstrap.min.css' ?>">
  <link rel="stylesheet" href="<?= $isRtl ? '/assets/css/site.rtl.css' : '/assets/css/site.css' ?>">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <?php if (!empty($settings['company_name'])): ?>
    <meta property="og:site_name" content="<?= htmlspecialchars($settings['company_name']) ?>">
  <?php endif; ?>
  <meta property="og:title" content="<?= htmlspecialchars($settings['meta_title'] ?? 'TechCo') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($settings['meta_description'] ?? 'Professional hosting and technology solutions for your business') ?>">
  <meta property="og:type" content="website">
</head>
<body>

<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 hero-content">
        <h1 class="hero-title">Powerful Hosting Solutions</h1>
        <p class="hero-subtitle">
          Fast, secure, and reliable hosting for your business. Get started today with our premium services and experience the difference.
        </p>
        <div class="hero-buttons">
          <a href="/services" class="btn btn-light btn-lg">
            <i class="fas fa-rocket <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>Our Services
          </a>
          <a href="/server-plans" class="btn btn-outline-light btn-lg">
            <i class="fas fa-server <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>View Plans
          </a>
        </div>
      </div>

      <div class="col-lg-6 text-center d-none d-lg-block">
        <div class="hero-illustration">
          <div style="font-size: 280px; color: rgba(255,255,255,0.3);">
            <i class="fas fa-server" aria-hidden="true"></i>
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
          <div class="card service-card h-100">
            <div class="card-body text-center">
              <div class="service-icon">
                <i class="<?= htmlspecialchars($service['icon'] ?? 'fas fa-cog') ?>" aria-hidden="true"></i>
              </div>
              <h4 class="card-title"><?= htmlspecialchars($service['title']) ?></h4>
              <p class="card-text"><?= htmlspecialchars($service['summary'] ?? '') ?></p>
              <a href="/service/<?= htmlspecialchars($service['slug']) ?>" class="btn btn-primary btn-sm mt-2">
                Learn More
                <i class="fas fa-arrow-right <?= $isRtl ? 'me-1' : 'ms-1' ?>" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-4">
      <a href="/services" class="btn btn-outline-primary btn-lg">
        View All Services
        <i class="fas fa-arrow-right <?= $isRtl ? 'me-2' : 'ms-2' ?>" aria-hidden="true"></i>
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
          <div class="card plan-card <?= !empty($plan['is_featured']) ? 'featured' : '' ?> position-relative h-100">
            <?php if (!empty($plan['is_featured'])): ?>
              <span class="plan-badge">Most Popular</span>
            <?php endif; ?>

            <div class="card-body text-center d-flex flex-column">
              <h3 class="card-title mb-3"><?= htmlspecialchars($plan['name']) ?></h3>

              <div class="plan-price mb-1">
                $<?= number_format((float)($plan['price'] ?? 0), 2) ?>
              </div>
              <p class="text-muted mb-4">/ <?= htmlspecialchars($plan['period'] ?? 'month') ?></p>

              <ul class="plan-features text-start <?= $isRtl ? 'text-end' : '' ?>">
                <?php if (!empty($plan['cpu'])): ?>
                  <li><i class="fas fa-check-circle" aria-hidden="true"></i> <?= htmlspecialchars($plan['cpu']) ?></li>
                <?php endif; ?>
                <?php if (!empty($plan['ram'])): ?>
                  <li><i class="fas fa-check-circle" aria-hidden="true"></i> <?= htmlspecialchars($plan['ram']) ?> RAM</li>
                <?php endif; ?>
                <?php if (!empty($plan['storage'])): ?>
                  <li><i class="fas fa-check-circle" aria-hidden="true"></i> <?= htmlspecialchars($plan['storage']) ?> Storage</li>
                <?php endif; ?>
                <?php if (!empty($plan['bandwidth'])): ?>
                  <li><i class="fas fa-check-circle" aria-hidden="true"></i> <?= htmlspecialchars($plan['bandwidth']) ?> Bandwidth</li>
                <?php endif; ?>
                <?php if (!empty($plan['features'])):
                  $features = array_slice(array_filter(array_map('trim', explode("\n", (string)$plan['features']))), 0, 3);
                  foreach ($features as $f): ?>
                    <li><i class="fas fa-check-circle" aria-hidden="true"></i> <?= htmlspecialchars($f) ?></li>
                <?php endforeach; endif; ?>
              </ul>

              <a href="/server-plans" class="btn btn-primary w-100 mt-auto">
                Get Started
                <i class="fas fa-arrow-right <?= $isRtl ? 'me-1' : 'ms-1' ?>" aria-hidden="true"></i>
              </a>
            </div>

          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-4">
      <a href="/server-plans" class="btn btn-outline-primary btn-lg">
        View All Plans
        <i class="fas fa-arrow-right <?= $isRtl ? 'me-2' : 'ms-2' ?>" aria-hidden="true"></i>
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
              <img
                loading="lazy"
                src="<?= htmlspecialchars($article['cover_image_path']) ?>"
                class="news-image"
                alt="<?= htmlspecialchars($article['title']) ?>"
              >
            <?php else: ?>
              <div class="news-image bg-light d-flex align-items-center justify-content-center">
                <i class="fas fa-newspaper fa-2x text-muted" aria-hidden="true"></i>
              </div>
            <?php endif; ?>

            <div class="card-body d-flex flex-column">
              <p class="news-date mb-2">
                <i class="far fa-calendar <?= $isRtl ? 'ms-1' : 'me-1' ?>" aria-hidden="true"></i>
                <?= !empty($article['published_at']) ? date('M d, Y', strtotime($article['published_at'])) : '' ?>
              </p>

              <h5 class="card-title"><?= htmlspecialchars($article['title']) ?></h5>
              <p class="card-text">
                <?= htmlspecialchars(mb_strimwidth((string)($article['summary'] ?? ''), 0, 95, '...')) ?>
              </p>

              <div class="mt-auto">
                <a href="/news/<?= htmlspecialchars($article['slug']) ?>" class="btn btn-outline-primary btn-sm">
                  Read More
                  <i class="fas fa-arrow-right <?= $isRtl ? 'me-1' : 'ms-1' ?>" aria-hidden="true"></i>
                </a>
              </div>
            </div>

          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-4">
      <a href="/news" class="btn btn-outline-primary btn-lg">
        View All News
        <i class="fas fa-arrow-right <?= $isRtl ? 'me-2' : 'ms-2' ?>" aria-hidden="true"></i>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<div class="container">
  <section class="cta-section">
    <div class="cta-content text-center px-4">
      <h2 class="display-6 fw-bold mb-3">Need a Custom Solution?</h2>
      <p class="lead mb-4 opacity-90">
        Tell us what you need and we'll craft the perfect plan for you.
      </p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="/contact" class="btn btn-light btn-lg">
          <i class="fas fa-envelope <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>Contact Us
        </a>
        <a href="/services" class="btn btn-outline-light btn-lg">
          <i class="fas fa-info-circle <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>Learn More
        </a>
      </div>
    </div>
  </section>
</div>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
