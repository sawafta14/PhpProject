<?php
// The $message variable comes from Auth::deny()
$msg = $message ?? 'You do not have permission to access this page';
?>
<div class="container my-5" dir="ltr">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <div class="d-flex align-items-center mb-3">
            <div class="me-3" style="width:48px;height:48px;border-radius:12px;background:#fee2e2;display:flex;align-items:center;justify-content:center;">
              <i class="fas fa-ban" style="color:#ef4444;font-size:20px;"></i>
            </div>
            <div>
              <h1 class="h5 mb-1" style="margin:0;">Access Denied</h1>
              <div class="text-muted" style="font-size:.95rem">You are not authorized to view this page</div>
            </div>
          </div>

          <p class="mb-4" style="font-size:1rem;line-height:1.8;">
            <?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?>
          </p>

          <div class="d-flex gap-2">
            <a href="/" class="btn btn-outline-secondary">
              <i class="fas fa-arrow-left me-1"></i> Back to Home
            </a>

            <?php if (!\App\Models\Auth::check()): ?>
              <a href="/login" class="btn btn-primary">
                <i class="fas fa-sign-in-alt me-1"></i> Log In
              </a>
            <?php else: ?>
              <?php if (\App\Models\Auth::can('view_admin')): ?>
                <a href="/admin" class="btn btn-primary">
                  <i class="fas fa-gauge-high me-1"></i> Go to Dashboard
                </a>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="text-muted mt-3" style="font-size:.9rem">
        Status Code: <strong>403</strong>
      </div>
    </div>
  </div>
</div>
