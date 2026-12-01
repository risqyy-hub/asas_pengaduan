<section class="page-heading">
  <span class="eyebrow">AKSES TERBATAS</span>
  <h1>Akses ditolak</h1>
  <p>Anda tidak memiliki izin untuk membuka halaman ini.</p>
</section>

<section class="glass-card empty-state">
  <span class="empty-icon"><i class="bi bi-shield-lock"></i></span>
  <h3>Halaman ini tidak tersedia untuk role Anda</h3>
  <p>Silakan kembali ke dashboard sesuai akun Anda.</p>
  <a class="btn-aqua" href="<?= e(url(dashboard_path(current_user()['role']))) ?>">
    <i class="bi bi-arrow-left"></i> Kembali ke dashboard
  </a>
</section>
