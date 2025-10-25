<style>
  .services-page {
    padding: 4rem 0;
    background: #fafbfc;
  }

  .services-header {
    text-align: center;
    margin-bottom: 3rem;
  }

  .services-title {
    font-size: 2.2rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.8rem;
    letter-spacing: -0.01em;
  }

  .services-subtitle {
    color: #7f8c9a;
    font-size: 1rem;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
  }

  .services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
  }

  .service-card {
    background: white;
    border: 1px solid #e4e7eb;
    border-radius: 12px;
    padding: 1.8rem;
    transition: all 0.25s ease;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    height: 100%;
    display: flex;
    flex-direction: column;
  }

  .service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(74, 144, 226, 0.08);
    border-color: #4a90e2;
  }

  .service-icon-wrapper {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #4a90e2 0%, #5dade2 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.3rem;
    transition: transform 0.25s ease;
  }

  .service-card:hover .service-icon-wrapper {
    transform: scale(1.08);
  }

  .service-icon-wrapper i {
    font-size: 1.5rem;
    color: white;
  }

  .service-card-title {
    font-size: 1.15rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.8rem;
  }

  .service-card-text {
    color: #5a6c7d;
    font-size: 0.93rem;
    line-height: 1.6;
    margin-bottom: 1.3rem;
    flex-grow: 1;
  }

  .service-card-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.6rem 1.3rem;
    background: #4a90e2;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.25s ease;
    align-self: flex-start;
  }

  .service-card-link:hover {
    background: #357abd;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(74, 144, 226, 0.25);
  }

  .service-card-link i {
    font-size: 0.85rem;
    transition: transform 0.25s ease;
  }

  .service-card-link:hover i {
    transform: translateX(3px);
  }

  .empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border: 1px solid #e4e7eb;
    border-radius: 12px;
    max-width: 500px;
    margin: 0 auto;
  }

  .empty-state-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.4;
  }

  .empty-state-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
  }

  .empty-state-text {
    color: #7f8c9a;
    font-size: 0.95rem;
    line-height: 1.6;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .services-page {
      padding: 3rem 0;
    }

    .services-title {
      font-size: 1.8rem;
    }

    .services-header {
      margin-bottom: 2rem;
    }

    .services-grid {
      grid-template-columns: 1fr;
      gap: 1.2rem;
    }

    .service-card {
      padding: 1.5rem;
    }
  }
</style>

<div class="services-page">
  <div class="container">
    <div class="services-header">
      <h1 class="services-title">Our Services</h1>
      <p class="services-subtitle">
        Explore our comprehensive range of professional services designed to meet your business needs
      </p>
    </div>

    <?php if (empty($services)): ?>
      <div class="empty-state">
        <div class="empty-state-icon">🔧</div>
        <h3 class="empty-state-title">No Services Available</h3>
        <p class="empty-state-text">
          We're currently updating our services. Please check back soon for exciting new offerings.
        </p>
      </div>
    <?php else: ?>
      <div class="services-grid">
        <?php foreach ($services as $s): ?>
          <div class="service-card">
            <div class="service-icon-wrapper">
              <i class="<?= htmlspecialchars($s['icon'] ?: 'fas fa-cog') ?>"></i>
            </div>
            <h5 class="service-card-title"><?= htmlspecialchars($s['title']) ?></h5>
            <p class="service-card-text"><?= htmlspecialchars($s['summary'] ?? '') ?></p>
            <a class="service-card-link" href="/service/<?= htmlspecialchars($s['slug']) ?>">
              Learn More
              <i class="fas fa-arrow-left"></i>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>