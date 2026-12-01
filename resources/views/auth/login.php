<div class="login-layout">
  <div class="login-intro">
    <a class="brand login-brand" href="<?= e(url('login')) ?>">
      <span class="brand-mark"><i class="bi bi-droplet-half"></i></span>
      <span><strong>RuangAdu</strong><small>LAYANAN SEKOLAH</small></span>
    </a>

    <div class="intro-copy">
      <img class="school-logo" src="<?= e(url('assets/img/logo-smk.png')) ?>" alt="Logo SMK PGRI 2 Ponorogo" onerror="this.hidden=true">
      <span class="eyebrow"><span class="eyebrow-dot"></span>PORTAL PENGADUAN TERPADU</span>
      <h1>Suara Anda,<br><em>perubahan kita.</em></h1>
      <p>Sampaikan aspirasi dan kendala layanan sekolah dengan mudah. Kami siap mendengar dan menindaklanjuti.</p>
      <div class="intro-points">
        <span><i class="bi bi-shield-check"></i> Aman & terpercaya</span>
        <span><i class="bi bi-clock-history"></i> Pantau setiap proses</span>
      </div>
    </div>

    <div class="intro-footer">Membangun lingkungan sekolah yang lebih baik, bersama.</div>
  </div>

  <section class="login-card glass-card">
    <div class="mobile-brand brand">
      <span class="brand-mark"><i class="bi bi-droplet-half"></i></span>
      <span><strong>RuangAdu</strong><small>LAYANAN SEKOLAH</small></span>
    </div>
    <div class="login-heading">
      <div class="login-icon"><i class="bi bi-person-check"></i></div>
      <h2>Selamat datang</h2>
      <p>Masuk untuk melanjutkan ke portal Anda.</p>
    </div>
    <form method="post" action="<?= e(url('login')) ?>" class="form-stack">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="username">Username</label>
        <div class="input-wrap">
          <i class="bi bi-person"></i>
          <input id="username" name="username" type="text" placeholder="Masukkan username" autocomplete="username" maxlength="50" required autofocus>
        </div>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrap">
          <i class="bi bi-lock"></i>
          <input id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" required>
          <button class="password-toggle" type="button" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
        </div>
      </div>
      <button class="btn-aqua btn-block" type="submit">
        <span>Masuk ke portal</span><i class="bi bi-arrow-right"></i>
      </button>
    </form>
    <div class="login-note">
      <i class="bi bi-info-circle"></i>
      <span>Gunakan akun yang telah diberikan oleh administrator sekolah.</span>
    </div>
    <div class="login-bottom">SISTEM PENGADUAN LAYANAN SEKOLAH</div>
  </section>
</div>
