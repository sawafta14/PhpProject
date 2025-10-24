<div class="container py-5">
  <h1 class="mb-4">Our Services</h1>
  <?php if (empty($services)): ?>
    <div class="alert alert-info">لا توجد خدمات منشورة حالياً.</div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($services as $s): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100">
            <div class="card-body">
              <div class="mb-2"><i class="<?= htmlspecialchars($s['icon'] ?: 'fas fa-cog') ?>"></i></div>
              <h5 class="card-title mb-2"><?= htmlspecialchars($s['title']) ?></h5>
              <p class="text-muted mb-3"><?= htmlspecialchars($s['summary'] ?? '') ?></p>
              <a class="btn btn-primary btn-sm" href="/service/<?= htmlspecialchars($s['slug']) ?>">تفاصيل</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
