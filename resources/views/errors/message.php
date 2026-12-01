<section class="page-heading">
  <span class="eyebrow">INFORMASI</span>
  <h1><?= e($title ?? 'Informasi') ?></h1>
  <p><?= e($message ?? '') ?></p>
</section>

<section class="glass-card empty-state">
  <span class="empty-icon"><i class="bi bi-info-circle"></i></span>
  <a class="btn-glass-outline" href="<?= e(url(current_user() ? dashboard_path(current_user()['role']) : 'login')) ?>">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</section>
