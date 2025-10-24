<div class="container py-5">
  <h1 class="mb-4">Latest News</h1>
  <?php if (empty($news)): ?>
    <div class="alert alert-info">لا توجد أخبار منشورة.</div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($news as $article): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100">
            <?php if (!empty($article['cover_image_path'])): ?>
              <img class="card-img-top" style="height:200px;object-fit:cover" src="<?= htmlspecialchars($article['cover_image_path']) ?>" alt="">
            <?php endif; ?>
            <div class="card-body d-flex flex-column">
              <div class="text-muted small mb-2"><?= !empty($article['published_at']) ? date('M d, Y', strtotime($article['published_at'])) : '' ?></div>
              <h5 class="card-title"><?= htmlspecialchars($article['title']) ?></h5>
              <p class="card-text text-muted"><?= htmlspecialchars(mb_strimwidth($article['summary'] ?? '', 0, 120, '…')) ?></p>
              <div class="mt-auto">
                <a class="btn btn-outline-primary btn-sm" href="/news/<?= htmlspecialchars($article['slug']) ?>">اقرأ المزيد</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
