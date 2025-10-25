<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Latest News - <?php echo htmlspecialchars($settings['company_name'] ?? 'TechCo'); ?></title>
  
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
      background: var(--lighter-bg);
      line-height: 1.7;
      font-size: 15px;
    }

    /* Page Header */
    .page-header {
      background: linear-gradient(135deg, #5a9fd4 0%, #6ba3e8 100%);
      color: #fff;
      padding: 70px 0 90px;
      position: relative;
      overflow: hidden;
      margin-bottom: 50px;
    }
    
    .page-header::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 30% 40%, rgba(255, 255, 255, 0.1) 0%, transparent 60%);
      opacity: 0.7;
    }

    .page-header::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      right: 0;
      height: 60px;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80"><path fill="%23f5f7fa" d="M0,40L48,38C96,36,192,32,288,34C384,36,480,44,576,46C672,48,768,44,864,40C960,36,1056,32,1152,34C1248,36,1344,44,1392,48L1440,52L1440,80L0,80Z"></path></svg>') no-repeat bottom;
      background-size: cover;
    }

    .page-header-content {
      position: relative;
      z-index: 1;
    }

    .page-title {
      font-size: 2.5rem;
      font-weight: 600;
      margin-bottom: 0.8rem;
      animation: fadeInUp 0.7s ease-out;
      letter-spacing: -0.01em;
    }

    .page-subtitle {
      font-size: 1.1rem;
      opacity: 0.92;
      animation: fadeInUp 0.7s ease-out 0.15s both;
      line-height: 1.7;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* News Section */
    .news-section {
      padding-bottom: 80px;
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
      height: 200px;
      object-fit: cover;
      width: 100%;
      transition: transform 0.4s ease;
      background: var(--light-bg);
    }

    .news-card:hover .news-image {
      transform: scale(1.04);
    }

    .news-image-placeholder {
      height: 200px;
      background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-color) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.4s ease;
    }

    .news-card:hover .news-image-placeholder {
      transform: scale(1.04);
    }

    .news-image-placeholder i {
      font-size: 3rem;
      color: rgba(255, 255, 255, 0.8);
    }

    .news-date {
      font-size: 0.85rem;
      color: var(--light-text);
      font-weight: 400;
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .news-card .card-title {
      font-weight: 600;
      color: var(--dark-color);
      transition: color 0.25s ease;
      font-size: 1.15rem;
      line-height: 1.4;
    }

    .news-card:hover .card-title {
      color: var(--primary-color);
    }

    .news-card .card-text {
      color: var(--text-color);
      line-height: 1.7;
      font-size: 0.95rem;
    }

    .card-body {
      padding: 1.5rem;
    }

    /* Alert Styles */
    .alert-info {
      background: #e8f4fd;
      border: 1px solid var(--primary-light);
      color: var(--primary-dark);
      border-radius: 8px;
      padding: 1.5rem;
      font-size: 1rem;
    }

    .alert-info i {
      margin-right: 0.5rem;
    }

    /* Buttons */
    .btn {
      padding: 10px 22px;
      border-radius: 6px;
      font-weight: 500;
      transition: all 0.25s ease;
      border: none;
      font-size: 0.9rem;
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
      box-shadow: 0 4px 10px rgba(74, 144, 226, 0.2);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .page-title { 
        font-size: 2rem; 
      }
      .page-header { 
        padding: 50px 0 70px; 
        margin-bottom: 35px;
      }
      .news-section {
        padding-bottom: 50px;
      }
    }

    /* Smooth Scrolling */
    html { 
      scroll-behavior: smooth; 
    }

    /* Selection Color */
    ::selection {
      background: var(--primary-light);
      color: #fff;
    }
  </style>
</head>
<body>

<!-- Page Header -->
<div class="page-header">
  <div class="container">
    <div class="page-header-content text-center">
      <h1 class="page-title">
        <i class="fas fa-newspaper me-2"></i>Latest News
      </h1>
      <p class="page-subtitle">Stay updated with our latest articles and insights</p>
    </div>
  </div>
</div>

<!-- News Section -->
<div class="container news-section">
  <?php if (empty($news)): ?>
    <div class="alert alert-info" role="alert">
      <i class="fas fa-info-circle"></i>
      No news articles published yet. Check back soon for updates!
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($news as $article): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card news-card">
            <?php if (!empty($article['cover_image_path'])): ?>
              <img src="<?= htmlspecialchars($article['cover_image_path']) ?>" 
                   class="news-image" 
                   alt="<?= htmlspecialchars($article['title']) ?>">
            <?php else: ?>
              <div class="news-image-placeholder">
                <i class="fas fa-newspaper"></i>
              </div>
            <?php endif; ?>
            
            <div class="card-body d-flex flex-column">
              <div class="news-date mb-2">
                <i class="far fa-calendar"></i>
                <?= !empty($article['published_at']) ? date('M d, Y', strtotime($article['published_at'])) : 'Not published' ?>
              </div>
              
              <h5 class="card-title mb-3">
                <?= htmlspecialchars($article['title']) ?>
              </h5>
              
              <p class="card-text mb-3">
                <?= htmlspecialchars(mb_strimwidth($article['summary'] ?? '', 0, 120, '…')) ?>
              </p>
              
              <div class="mt-auto">
                <a href="/news/<?= htmlspecialchars($article['slug']) ?>" 
                   class="btn btn-outline-primary btn-sm">
                  Read More <i class="fas fa-arrow-right ms-1"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

</body>
</html>