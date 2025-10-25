<style>
  /* Soft Footer Styles */
  .modern-footer {
    background: #f5f7fa;
    color: #5a6c7d;
    padding: 3.5rem 0 1.5rem;
    margin-top: 5rem;
    position: relative;
    border-top: 1px solid #e4e7eb;
  }

  .footer-content {
    position: relative;
    z-index: 1;
  }

  /* Footer Sections */
  .footer-section {
    margin-bottom: 2rem;
  }

  .footer-section h5 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 1.2rem;
    font-size: 1rem;
    position: relative;
    display: inline-block;
  }

  .footer-section h5::after {
    content: '';
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 35px;
    height: 2px;
    background: #4a90e2;
    border-radius: 2px;
  }

  /* Footer Links */
  .footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .footer-links li {
    margin-bottom: 0.6rem;
  }

  .footer-links a {
    color: #7f8c9a;
    text-decoration: none;
    transition: all 0.25s ease;
    display: inline-flex;
    align-items: center;
    font-size: 0.93rem;
  }

  .footer-links a i {
    margin-left: 6px;
    transition: transform 0.25s ease;
    opacity: 0;
    font-size: 0.75rem;
  }

  .footer-links a:hover {
    color: #4a90e2;
    padding-right: 8px;
  }

  .footer-links a:hover i {
    opacity: 1;
    transform: translateX(-3px);
  }

  /* Social Media Icons */
  .social-links {
    display: flex;
    gap: 0.8rem;
    margin-top: 1.2rem;
  }

  .social-links a {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    border-radius: 8px;
    color: #7f8c9a;
    text-decoration: none;
    transition: all 0.25s ease;
    border: 1px solid #e4e7eb;
  }

  .social-links a i {
    font-size: 0.95rem;
  }

  .social-links a:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 10px rgba(74, 144, 226, 0.15);
    border-color: #4a90e2;
    color: #4a90e2;
    background: #f8fafb;
  }

  /* Newsletter */
  .newsletter-form {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
    max-width: 380px;
  }

  .newsletter-form input {
    flex: 1;
    padding: 0.7rem 1.1rem;
    border: 1.5px solid #e4e7eb;
    border-radius: 6px;
    background: #fff;
    color: #2c3e50;
    outline: none;
    transition: all 0.25s ease;
    font-size: 0.93rem;
  }

  .newsletter-form input:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
  }

  .newsletter-form input::placeholder {
    color: #8895a7;
  }

  .newsletter-form button {
    padding: 0.7rem 1.5rem;
    border: none;
    border-radius: 6px;
    background: #4a90e2;
    color: #fff;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.25s ease;
    white-space: nowrap;
    font-size: 0.93rem;
  }

  .newsletter-form button:hover {
    background: #357abd;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(74, 144, 226, 0.25);
  }

  /* Footer Bottom */
  .footer-bottom {
    margin-top: 2.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e4e7eb;
    text-align: center;
  }

  .footer-bottom p {
    margin: 0;
    color: #8895a7;
    font-size: 0.88rem;
  }

  .footer-bottom a {
    color: #4a90e2;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.25s ease;
  }

  .footer-bottom a:hover {
    color: #357abd;
  }

  /* Company Info */
  .company-info {
    margin-bottom: 1.2rem;
  }

  .company-logo {
    font-size: 1.5rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.9rem;
    display: inline-block;
  }

  .company-logo i {
    color: #4a90e2;
    margin-left: 0.3rem;
  }

  .company-description {
    color: #7f8c9a;
    font-size: 0.93rem;
    line-height: 1.6;
    max-width: 280px;
  }

  /* Back to Top Button */
  .back-to-top {
    position: fixed;
    bottom: 25px;
    left: 25px;
    width: 45px;
    height: 45px;
    background: #4a90e2;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(74, 144, 226, 0.25);
    transition: all 0.25s ease;
    opacity: 0;
    visibility: hidden;
    z-index: 999;
  }

  .back-to-top.visible {
    opacity: 1;
    visibility: visible;
  }

  .back-to-top:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(74, 144, 226, 0.35);
    background: #357abd;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .modern-footer {
      padding: 2.5rem 0 1.2rem;
      margin-top: 3.5rem;
    }

    .footer-section {
      text-align: center;
    }

    .footer-section h5::after {
      left: 50%;
      transform: translateX(-50%);
    }

    .newsletter-form {
      flex-direction: column;
      max-width: 100%;
    }

    .newsletter-form button {
      width: 100%;
    }

    .company-description {
      max-width: 100%;
      margin-left: auto;
      margin-right: auto;
    }

    .social-links {
      justify-content: center;
    }

    .back-to-top {
      bottom: 20px;
      left: 20px;
      width: 42px;
      height: 42px;
    }
  }

  /* Newsletter description */
  .newsletter-desc {
    color: #7f8c9a;
    font-size: 0.9rem;
    margin-bottom: 0.9rem;
    line-height: 1.5;
  }
</style>

<footer class="modern-footer">
  <div class="container footer-content">
    <div class="row">
      <!-- Company Info -->
      <div class="col-lg-4 col-md-6 footer-section">
        <div class="company-info">
          <div class="company-logo">
            <i class="fas fa-cube"></i>
            TechCo
          </div>
          <p class="company-description">
            Professional hosting and technology solutions for your business. Fast, secure, and reliable services you can trust.
          </p>
          <div class="social-links">
            <a href="#" aria-label="Facebook">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" aria-label="Twitter">
              <i class="fab fa-twitter"></i>
            </a>
            <a href="#" aria-label="LinkedIn">
              <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="#" aria-label="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="#" aria-label="GitHub">
              <i class="fab fa-github"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-2 col-md-6 footer-section">
        <h5>Quick Links</h5>
        <ul class="footer-links">
          <li><a href="/"><i class="fas fa-chevron-left"></i>Home</a></li>
          <li><a href="/services"><i class="fas fa-chevron-left"></i>Services</a></li>
          <li><a href="/server-plans"><i class="fas fa-chevron-left"></i>Pricing</a></li>
          <li><a href="/news"><i class="fas fa-chevron-left"></i>News</a></li>
          <li><a href="/contact"><i class="fas fa-chevron-left"></i>Contact</a></li>
        </ul>
      </div>

      <!-- Resources -->
      <div class="col-lg-2 col-md-6 footer-section">
        <h5>Resources</h5>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-chevron-left"></i>Documentation</a></li>
          <li><a href="#"><i class="fas fa-chevron-left"></i>API Reference</a></li>
          <li><a href="#"><i class="fas fa-chevron-left"></i>Help Center</a></li>
          <li><a href="#"><i class="fas fa-chevron-left"></i>Blog</a></li>
          <li><a href="#"><i class="fas fa-chevron-left"></i>Support</a></li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div class="col-lg-4 col-md-6 footer-section">
        <h5>Stay Updated</h5>
        <p class="newsletter-desc">
          Subscribe to our newsletter for the latest updates and offers.
        </p>
        <form class="newsletter-form" onsubmit="return false;">
          <input type="email" placeholder="Your email address" required>
          <button type="submit">
            <i class="fas fa-paper-plane me-1"></i>Subscribe
          </button>
        </form>
      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <div class="row align-items-center">
        <div class="col-md-6 text-md-start text-center mb-3 mb-md-0">
          <p>
            © <?= date('Y') ?> <a href="/">TechCo</a>. All rights reserved.
          </p>
        </div>
        <div class="col-md-6 text-md-end text-center">
          <a href="#" class="me-3">Privacy Policy</a>
          <a href="#" class="me-3">Terms of Service</a>
          <a href="#">Cookie Policy</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" id="backToTop" aria-label="Back to top">
  <i class="fas fa-arrow-up"></i>
</a>

<script>
// Back to Top Button
window.addEventListener('scroll', function() {
  const backToTop = document.getElementById('backToTop');
  if (window.scrollY > 300) {
    backToTop.classList.add('visible');
  } else {
    backToTop.classList.remove('visible');
  }
});

document.getElementById('backToTop').addEventListener('click', function(e) {
  e.preventDefault();
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
});

// Newsletter Form
document.querySelector('.newsletter-form').addEventListener('submit', function(e) {
  e.preventDefault();
  const email = this.querySelector('input').value;
  if (email) {
    alert('Thank you for subscribing! We will keep you updated.');
    this.reset();
  }
});
</script>