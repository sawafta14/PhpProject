<style>
  .plans-section {
    padding: 4rem 0;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
  }
  
  .plans-header {
    text-align: center;
    margin-bottom: 3rem;
  }
  
  .plans-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 0.5rem;
  }
  
  .plans-subtitle {
    color: #718096;
    font-size: 1.1rem;
  }
  
  .plans-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    max-width: 1200px;
    margin: 0 auto;
  }
  
  .plan-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
  }
  
  .plan-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
  }
  
  .plan-card.featured {
    border-color: #667eea;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
  }
  
  .featured-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  .plan-name {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 1rem;
  }
  
  .plan-price {
    display: flex;
    align-items: baseline;
    margin-bottom: 1.5rem;
  }
  
  .price-amount {
    font-size: 3rem;
    font-weight: 800;
    color: #667eea;
    line-height: 1;
  }
  
  .price-currency {
    font-size: 1.5rem;
    font-weight: 600;
    color: #667eea;
    margin-right: 0.25rem;
  }
  
  .price-period {
    font-size: 1rem;
    color: #718096;
    margin-left: 0.5rem;
  }
  
  .plan-features {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  
  .plan-features li {
    padding: 0.75rem 0;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    color: #4a5568;
  }
  
  .plan-features li:last-child {
    border-bottom: none;
  }
  
  .feature-icon {
    width: 20px;
    height: 20px;
    background: #eef2ff;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-left: 0.75rem;
    flex-shrink: 0;
  }
  
  .feature-icon svg {
    width: 12px;
    height: 12px;
    fill: #667eea;
  }
  
  .feature-label {
    font-weight: 600;
    margin-left: 0.5rem;
  }
  
  .feature-value {
    color: #2d3748;
  }
  
  .btn-select {
    width: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 1rem;
    border-radius: 10px;
    font-weight: 600;
    font-size: 1rem;
    margin-top: 1.5rem;
    transition: all 0.3s ease;
    cursor: pointer;
  }
  
  .btn-select:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
  }
  
  .empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    max-width: 600px;
    margin: 0 auto;
  }
  
  .empty-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
  }
  
  .empty-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.5rem;
  }
  
  .empty-message {
    color: #718096;
    font-size: 1rem;
  }
  
  @media (max-width: 768px) {
    .plans-title {
      font-size: 2rem;
    }
    
    .price-amount {
      font-size: 2.5rem;
    }
    
    .plans-grid {
      grid-template-columns: 1fr;
      gap: 1.5rem;
    }
  }
</style>

<div class="plans-section">
  <div class="container">
    <div class="plans-header">
      <h1 class="plans-title">Hosting Plans</h1>
      <p class="plans-subtitle">Choose the perfect plan for your needs</p>
    </div>

    <?php if (empty($server_plans)): ?>
      <div class="empty-state">
        <div class="empty-icon">📦</div>
        <h3 class="empty-title">No Plans Available</h3>
        <p class="empty-message">There are currently no active hosting plans. Please check back later.</p>
      </div>
    <?php else: ?>
      <div class="plans-grid">
        <?php foreach ($server_plans as $plan): ?>
          <div class="plan-card <?= !empty($plan['is_featured']) ? 'featured' : '' ?>">
            <?php if (!empty($plan['is_featured'])): ?>
              <div class="featured-badge">Popular</div>
            <?php endif; ?>
            
            <h3 class="plan-name"><?= htmlspecialchars($plan['name']) ?></h3>
            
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
            
            <button class="btn-select">Choose Plan</button>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>