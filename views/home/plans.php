<style>
  .plans-section {
    padding: 4rem 0;
    background: #fafbfc;
    min-height: 100vh;
  }
  
  .plans-header {
    text-align: center;
    margin-bottom: 3rem;
  }
  
  .plans-title {
    font-size: 2.2rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.8rem;
    letter-spacing: -0.01em;
  }
  
  .plans-subtitle {
    color: #7f8c9a;
    font-size: 1rem;
    line-height: 1.6;
  }
  
  .plans-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    max-width: 1200px;
    margin: 0 auto;
  }
  
  .plan-card {
    background: white;
    border-radius: 12px;
    padding: 1.8rem;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    transition: all 0.25s ease;
    border: 1px solid #e4e7eb;
    position: relative;
    overflow: hidden;
  }
  
  .plan-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(74, 144, 226, 0.1);
    border-color: #4a90e2;
  }
  
  .plan-card.featured {
    border-color: #4a90e2;
    background: linear-gradient(180deg, #f6f9fc 0%, #ffffff 100%);
    box-shadow: 0 4px 12px rgba(74, 144, 226, 0.12);
  }
  
  .featured-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: #4a90e2;
    color: white;
    padding: 0.35rem 0.9rem;
    border-radius: 16px;
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
  }
  
  .plan-name {
    font-size: 1.35rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1rem;
  }
  
  .plan-price {
    display: flex;
    align-items: baseline;
    margin-bottom: 1.5rem;
  }
  
  .price-amount {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    line-height: 1;
  }
  
  .price-currency {
    font-size: 1.3rem;
    font-weight: 600;
    color: #5a6c7d;
    margin-left: 0.2rem;
  }
  
  .price-period {
    font-size: 0.93rem;
    color: #7f8c9a;
    margin-right: 0.5rem;
  }
  
  .plan-features {
    list-style: none;
    padding: 0;
    margin: 0 0 1.5rem 0;
  }
  
  .plan-features li {
    padding: 0.7rem 0;
    border-bottom: 1px solid #e4e7eb;
    display: flex;
    align-items: center;
    color: #5a6c7d;
    font-size: 0.93rem;
  }
  
  .plan-features li:last-child {
    border-bottom: none;
  }
  
  .feature-icon {
    width: 18px;
    height: 18px;
    background: #e8f4f8;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-left: 0.7rem;
    flex-shrink: 0;
  }
  
  .feature-icon svg {
    width: 11px;
    height: 11px;
    fill: #52c41a;
  }
  
  .feature-label {
    font-weight: 500;
    margin-right: 0.5rem;
    color: #2c3e50;
  }
  
  .feature-value {
    color: #5a6c7d;
  }
  
  .btn-select {
    width: 100%;
    background: #4a90e2;
    color: white;
    border: none;
    padding: 0.8rem;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.93rem;
    transition: all 0.25s ease;
    cursor: pointer;
  }
  
  .btn-select:hover {
    background: #357abd;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(74, 144, 226, 0.25);
  }

  .btn-select:active {
    transform: translateY(0);
  }

  .plan-card.featured .btn-select {
    background: #4a90e2;
    box-shadow: 0 2px 6px rgba(74, 144, 226, 0.2);
  }

  .plan-card.featured .btn-select:hover {
    background: #357abd;
    box-shadow: 0 4px 10px rgba(74, 144, 226, 0.3);
  }
  
  .empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 12px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    border: 1px solid #e4e7eb;
    max-width: 500px;
    margin: 0 auto;
  }
  
  .empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.4;
  }
  
  .empty-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
  }
  
  .empty-message {
    color: #7f8c9a;
    font-size: 0.95rem;
    line-height: 1.6;
  }

  /* Plan description */
  .plan-description {
    color: #7f8c9a;
    font-size: 0.88rem;
    margin-bottom: 1.2rem;
    line-height: 1.5;
    min-height: 40px;
  }
  
  @media (max-width: 768px) {
    .plans-section {
      padding: 3rem 0;
    }

    .plans-title {
      font-size: 1.8rem;
    }
    
    .price-amount {
      font-size: 2.2rem;
    }
    
    .plans-grid {
      grid-template-columns: 1fr;
      gap: 1.2rem;
    }

    .plan-card {
      padding: 1.5rem;
    }
  }

  /* Additional features styling */
  .additional-features {
    margin-top: 1.2rem;
    padding-top: 1.2rem;
    border-top: 1px dashed #e4e7eb;
  }

  .additional-features-title {
    font-size: 0.85rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
  }

  .additional-features-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .additional-features-list li {
    padding: 0.4rem 0;
    font-size: 0.88rem;
    color: #7f8c9a;
    display: flex;
    align-items: center;
  }

  .additional-features-list li::before {
    content: '•';
    color: #4a90e2;
    font-weight: bold;
    margin-left: 0.5rem;
  }
</style>

<div class="plans-section">
  <div class="container">
    <div class="plans-header">
      <h1 class="plans-title">Hosting Plans</h1>
      <p class="plans-subtitle">Choose the perfect plan for your project needs</p>
    </div>

    <?php if (empty($server_plans)): ?>
      <div class="empty-state">
        <div class="empty-icon">📦</div>
        <h3 class="empty-title">No Plans Available</h3>
        <p class="empty-message">There are currently no active hosting plans. Please check back soon for new offerings.</p>
      </div>
    <?php else: ?>
      <div class="plans-grid">
        <?php foreach ($server_plans as $plan): ?>
          <div class="plan-card <?= !empty($plan['is_featured']) ? 'featured' : '' ?>">
            <?php if (!empty($plan['is_featured'])): ?>
              <div class="featured-badge">Popular</div>
            <?php endif; ?>
            
            <h3 class="plan-name"><?= htmlspecialchars($plan['name']) ?></h3>
            
            <?php if (!empty($plan['description'])): ?>
              <p class="plan-description"><?= htmlspecialchars($plan['description']) ?></p>
            <?php endif; ?>
            
            <div class="plan-price">
              <span class="price-currency">$</span>
              <span class="price-amount"><?= number_format((float)$plan['price'], 0) ?></span>
              <span class="price-period">/ <?= htmlspecialchars($plan['period']) ?></span>
            </div>
            
            <ul class="plan-features">
              <?php 
              $features = [
                'cpu' => ['label' => 'CPU', 'icon' => 'processor'],
                'ram' => ['label' => 'RAM', 'icon' => 'memory'],
                'storage' => ['label' => 'Storage', 'icon' => 'database'],
                'bandwidth' => ['label' => 'Bandwidth', 'icon' => 'network']
              ];
              
              foreach ($features as $key => $feature): 
                if (!empty($plan[$key])): 
              ?>
                <li>
                  <div class="feature-icon">
                    <svg viewBox="0 0 20 20">
                      <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                    </svg>
                  </div>
                  <span class="feature-label"><?= $feature['label'] ?>:</span>
                  <span class="feature-value"><?= htmlspecialchars($plan[$key]) ?></span>
                </li>
              <?php 
                endif;
              endforeach; 
              ?>
            </ul>

            <?php if (!empty($plan['features'])): 
              $additionalFeatures = array_filter(array_map('trim', explode("\n", (string)$plan['features'])));
              if (!empty($additionalFeatures)):
            ?>
              <div class="additional-features">
                <div class="additional-features-title">Additional Features</div>
                <ul class="additional-features-list">
                  <?php foreach (array_slice($additionalFeatures, 0, 3) as $feature): ?>
                    <li><?= htmlspecialchars($feature) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php 
              endif;
            endif; 
            ?>
            
            <button class="btn-select">Choose Plan</button>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>