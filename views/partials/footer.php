<style>
  /* Modern Footer Styles */
  .modern-footer {
    background: linear-gradient(180deg, #1a1a2e 0%, #16162a 100%);
    color: rgba(255, 255, 255, 0.8);
    padding: 4rem 0 2rem;
    margin-top: 6rem;
    position: relative;
    overflow: hidden;
  }

  .modern-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, #667eea, #764ba2, transparent);
  }

  .modern-footer::after {
    content: '';
    position: absolute;
    top: -50px;
    right: -100px;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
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
    color: #fff;
    font-weight: 700;
    margin-bottom: 1.5rem;
    font-size: 1.1rem;
    position: relative;
    display: inline-block;
  }

  .footer-section h5::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 40px;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
  }

  /* Footer Links */
  .footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .footer-links li {
    margin-bottom: 0.75rem;
  }

  .footer-links a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    font-size: 0.95rem;
  }

  .footer-links a i {
    margin-left: 8px;
    transition: transform 0.3s ease;
    opacity: 0;
  }

  .footer-links a:hover {
    color: #667eea;
    padding-right: 10px;
  }

  .footer-links a:hover i {
    opacity: 1;
    transform: translateX(-5px);
  }

  /* Social Media Icons */
  .social-links {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 1.5rem;
  }

  .social-links a {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(102, 126, 234, 0.1);
    border-radius: 12px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid rgba(102, 126, 234, 0.2);
    position: relative;
    overflow: hidden;
  }

  .social-links a::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #667eea, #764ba2);
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .social-links a i {
    position: relative;
    z-index: 1;
    font-size: 1.1rem;
  }

  .social-links a:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    border-color: #667eea;
  }

  .social-links a:hover::before {
    opacity: 1;
  }

  .social-links a:hover i {
    color: #fff;
  }

  /* Newsletter */
  .newsletter-form {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
    max-width: 400px;
  }

  .newsletter-form input {
    flex: 1;
    padding: 0.75rem 1.25rem;
    border: 1px solid rgba(102, 126, 234, 0.3);
    border-radius: 25px;
    background: rgba(255, 255, 255, 0.05);
    color: #fff;
    outline: none;
    transition: all 0.3s ease;
  }

  .newsletter-form input:focus {
    border-color: #667eea;
    background: rgba(255, 255, 255, 0.08);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  }

  .newsletter-form input::placeholder {
    color: rgba(255, 255, 255, 0.4);
  }

  .newsletter-form button {
    padding: 0.75rem 1.75rem;
    border: none;
    border-radius: 25px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
  }

  .newsletter-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
  }

  /* Footer Bottom */
  .footer-bottom {
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
  }

  .footer-bottom p {
    margin: 0;
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.9rem;
  }

  .footer-bottom a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
  }

  .footer-bottom a:hover {
    color: #764ba2;
  }

  /* Company Info */
  .company-info {
    margin-bottom: 1.5rem;
  }

  .company-logo {
    font-size: 1.75rem;
    font-weight: 800;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1rem;
    display: inline-block;
  }

  .company-description {
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.95rem;
    line-height: 1.6;
    max-width: 300px;
  }

  /* Payment Methods */
  .payment-methods {
    display: flex;
    gap: 0.75rem;
    justify-content: center;
    margin-top: 1.5rem;
    flex-wrap: wrap;
  }

  .payment-methods img {
    height: 30px;
    opacity: 0.6;
    transition: opacity 0.3s ease;
    filter: grayscale(1);
  }

  .payment-methods img:hover {
    opacity: 1;
    filter: grayscale(0);
  }

  /* Back to Top Button */
  .back-to-top {
    position: fixed;
    bottom: 30px;
    left: 30px;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-decoration: none;
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
    opacity: 0;
    visibility: hidden;
    z-index: 999;
  }

  .back-to-top.visible {
    opacity: 1;
    visibility: visible;
  }

  .back-to-top:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.5);
  }

  /* Responsive */
  @media (max-width: 768px) {
    .modern-footer {
      padding: 3rem 0 1.5rem;
      margin-top: 4rem;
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
      width: 45px;
      height: 45px;
    }
  }
</style>

<footer class="modern-footer">
  <div class="container footer-content">
    <div class="row">
      <!-- Company Info -->
      <div class="col-lg-4 col-md-6 footer-section">
        <div class="company-info">
          <div class="company-logo">
            <i class="fas fa-bolt me-2"></i>TechCo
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
        <p style="color: rgba(255, 255, 255, 0.6); font-size: 0.9rem; margin-bottom: 1rem;">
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