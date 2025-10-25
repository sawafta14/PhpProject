<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Us - <?php echo htmlspecialchars($settings['company_name'] ?? 'TechCo'); ?></title>
  
  <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    :root { 
      --primary-color: #4a90e2;
      --primary-dark: #357abd;
      --primary-light: #6ba3e8;
      --secondary-color: #7f8c9a;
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
      max-width: 600px;
      margin: 0 auto;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Contact Section */
    .contact-section {
      padding-bottom: 80px;
    }

    /* Contact Cards */
    .contact-card {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 2rem;
      text-align: center;
      transition: all 0.25s ease;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
      height: 100%;
    }

    .contact-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(74, 144, 226, 0.08);
      border-color: var(--primary-light);
    }

    .contact-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      font-size: 1.8rem;
      color: #fff;
      transition: transform 0.25s ease;
    }

    .contact-card:hover .contact-icon {
      transform: scale(1.1) rotate(5deg);
    }

    .contact-card h4 {
      color: var(--dark-color);
      font-weight: 600;
      font-size: 1.2rem;
      margin-bottom: 0.8rem;
    }

    .contact-card p {
      color: var(--text-color);
      margin-bottom: 0.5rem;
      font-size: 0.95rem;
    }

    .contact-card a {
      color: var(--primary-color);
      text-decoration: none;
      font-weight: 500;
      transition: color 0.25s ease;
    }

    .contact-card a:hover {
      color: var(--primary-dark);
      text-decoration: underline;
    }

    /* Contact Form Card */
    .form-card {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 2.5rem;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
      margin-top: 3rem;
    }

    .form-card h3 {
      color: var(--dark-color);
      font-weight: 600;
      font-size: 1.5rem;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }

    .form-card h3 i {
      color: var(--primary-color);
    }

    .form-label {
      color: var(--dark-color);
      font-weight: 500;
      margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
      border: 1.5px solid var(--border-color);
      border-radius: 6px;
      padding: 0.7rem 1rem;
      font-size: 0.95rem;
      transition: all 0.25s ease;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
      outline: none;
    }

    textarea.form-control {
      min-height: 130px;
      resize: vertical;
    }

    /* Buttons */
    .btn {
      padding: 12px 28px;
      border-radius: 6px;
      font-weight: 500;
      transition: all 0.25s ease;
      border: none;
      font-size: 0.95rem;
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

    /* Info Alert */
    .info-alert {
      background: linear-gradient(135deg, #e8f4fd 0%, #f0f7fc 100%);
      border: 1px solid var(--primary-light);
      border-radius: 10px;
      padding: 1.5rem;
      margin-top: 2rem;
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .info-alert i {
      font-size: 1.8rem;
      color: var(--primary-color);
      flex-shrink: 0;
    }

    .info-alert-content p {
      margin: 0;
      color: var(--text-color);
      line-height: 1.6;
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
      .contact-section {
        padding-bottom: 50px;
      }
      .form-card {
        padding: 1.8rem;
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
        <i class="fas fa-envelope me-2"></i>Contact Us
      </h1>
      <p class="page-subtitle">
        Have a question or need assistance? We're here to help you every step of the way.
      </p>
    </div>
  </div>
</div>

<!-- Contact Section -->
<div class="container contact-section">
  <!-- Contact Info Cards -->
  <div class="row g-4">
    <!-- Email Card -->
    <div class="col-md-6 col-lg-4">
      <div class="contact-card">
        <div class="contact-icon">
          <i class="fas fa-envelope"></i>
        </div>
        <h4>Email Us</h4>
        <p>Send us an email anytime</p>
        <a href="mailto:<?= htmlspecialchars($settings['company_email'] ?? 'info@example.com') ?>">
          <?= htmlspecialchars($settings['company_email'] ?? 'info@example.com') ?>
        </a>
      </div>
    </div>

    <!-- Phone Card -->
    <div class="col-md-6 col-lg-4">
      <div class="contact-card">
        <div class="contact-icon">
          <i class="fas fa-phone"></i>
        </div>
        <h4>Call Us</h4>
        <p>We're available during business hours</p>
        <?php if (!empty($settings['company_phone'])): ?>
          <a href="tel:<?= htmlspecialchars($settings['company_phone']) ?>">
            <?= htmlspecialchars($settings['company_phone']) ?>
          </a>
        <?php else: ?>
          <span class="text-muted">Available soon</span>
        <?php endif; ?>
      </div>
    </div>

    <!-- Location Card -->
    <div class="col-md-6 col-lg-4">
      <div class="contact-card">
        <div class="contact-icon">
          <i class="fas fa-map-marker-alt"></i>
        </div>
        <h4>Visit Us</h4>
        <p>Come visit our office</p>
        <?php if (!empty($settings['company_address'])): ?>
          <span><?= htmlspecialchars($settings['company_address']) ?></span>
        <?php else: ?>
          <span class="text-muted">Address coming soon</span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Contact Form Card -->
  <div class="form-card">
    <h3>
      <i class="fas fa-paper-plane"></i>
      Send Us a Message
    </h3>
    <form action="/contact/submit" method="POST">
      <div class="row g-3">
        <div class="col-md-6">
          <label for="name" class="form-label">Full Name *</label>
          <input type="text" class="form-control" id="name" name="name" required placeholder="John Doe">
        </div>
        
        <div class="col-md-6">
          <label for="email" class="form-label">Email Address *</label>
          <input type="email" class="form-control" id="email" name="email" required placeholder="john@example.com">
        </div>
        
        <div class="col-md-6">
          <label for="phone" class="form-label">Phone Number</label>
          <input type="tel" class="form-control" id="phone" name="phone" placeholder="+1 (555) 123-4567">
        </div>
        
        <div class="col-md-6">
          <label for="subject" class="form-label">Subject *</label>
          <select class="form-select" id="subject" name="subject" required>
            <option value="">Select a subject</option>
            <option value="general">General Inquiry</option>
            <option value="support">Technical Support</option>
            <option value="sales">Sales Question</option>
            <option value="billing">Billing Issue</option>
            <option value="feedback">Feedback</option>
          </select>
        </div>
        
        <div class="col-12">
          <label for="message" class="form-label">Your Message *</label>
          <textarea class="form-control" id="message" name="message" required placeholder="Tell us how we can help you..."></textarea>
        </div>
        
        <div class="col-12">
          <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-paper-plane me-2"></i>Send Message
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- Info Alert -->
  <div class="info-alert">
    <i class="fas fa-info-circle"></i>
    <div class="info-alert-content">
      <p><strong>Quick Response Time:</strong> We typically respond to all inquiries within 24 hours during business days. For urgent matters, please call us directly.</p>
    </div>
  </div>
</div>

</body>
</html>