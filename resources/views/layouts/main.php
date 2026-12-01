<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#eaf8ff">
  <title><?= e($title ?? 'Sistem Pengaduan') ?> · Pengaduan Sekolah</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e(url('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body class="<?= current_user() ? 'app-body' : 'auth-body' ?>">
<?php
if (current_user()):
    $navRole = current_user()['role'];
    $activePath = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
    $basePath = trim(BASE_URL, '/');
    if ($basePath !== '' && str_starts_with($activePath, $basePath)) {
        $activePath = trim(substr($activePath, strlen($basePath)), '/');
    }

    $links = match ($navRole) {
        'admin' => [['admin', 'grid-1x2', 'Dashboard'], ['admin/akun', 'people', 'Kelola Akun']],
        'petugas' => [['petugas', 'grid-1x2', 'Dashboard'], ['petugas/pengaduan', 'inbox', 'Pengaduan']],
        default => [
            ['pelapor', 'grid-1x2', 'Dashboard'],
            ['pelapor/pengaduan', 'file-earmark-text', 'Pengaduan Saya'],
            ['pelapor/pengaduan/buat', 'plus-circle', 'Buat Pengaduan'],
        ],
    };
?>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= e(url(dashboard_path($navRole))) ?>"><span class="brand-mark"><i class="bi bi-droplet-half"></i></span><span><strong>RuangAdu</strong><small>LAYANAN SEKOLAH</small></span><img class="school-logo-small" src="<?= e(url('assets/img/logo-smk.png')) ?>" alt="Logo SMK PGRI 2 Ponorogo" onerror="this.hidden=true"></a>
    <div class="nav-caption">MENU UTAMA</div>
    <nav class="side-nav">
      <?php foreach ($links as [$href, $icon, $label]):
          $isActive = $activePath === $href
              || ($href === 'admin/akun' && str_starts_with($activePath, 'admin/akun'))
              || ($href === 'petugas/pengaduan' && str_starts_with($activePath, 'petugas/pengaduan'))
              || ($href === 'pelapor/pengaduan'
                  && str_starts_with($activePath, 'pelapor/pengaduan')
                  && $activePath !== 'pelapor/pengaduan/buat');
      ?>
      <a class="nav-link <?= $isActive?'active':'' ?>" href="<?= e(url($href)) ?>"><i class="bi bi-<?= e($icon) ?>"></i><span><?= e($label) ?></span></a>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar-bottom">
      <div class="help-card">
        <span class="help-icon"><i class="bi bi-headset"></i></span>
        <strong>Butuh bantuan?</strong>
        <small>Hubungi petugas layanan sekolah.</small>
      </div>
      <div class="user-mini">
        <span class="avatar"><?= e(mb_strtoupper(mb_substr(current_user()['nama'], 0, 1))) ?></span>
        <span class="user-meta">
          <strong><?= e(current_user()['nama']) ?></strong>
          <small><?= e(role_label($navRole)) ?></small>
        </span>
        <form method="post" action="<?= e(url('logout')) ?>">
          <?= csrf_field() ?>
          <button class="icon-button" type="submit" title="Keluar" aria-label="Keluar">
            <i class="bi bi-box-arrow-right"></i>
          </button>
        </form>
      </div>
    </div>
  </aside>
   <main class="main-area">
     <header class="topbar">
       <button class="menu-toggle btn-glass-outline" id="menuToggle" type="button" aria-label="Buka menu">
         <i class="bi bi-list"></i>
       </button>
       <div class="breadcrumb">RuangAdu <i class="bi bi-chevron-right"></i> <span><?= e($title ?? 'Dashboard') ?></span></div>
       <div class="top-user"><span class="top-indicator"></span>Portal layanan sekolah</div>
     </header>
     <div class="page-content">
<?php else: ?>
<main class="auth-shell">
<?php endif; ?>
<?php if ($flash = pull_flash()): ?>
  <div class="alert alert-<?= e($flash['type']) ?>">
    <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
    <span><?= e($flash['message']) ?></span>
    <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
  </div>
<?php endif; ?>
<?php require $viewFile; ?>
<?php if (current_user()): ?>
     </div>
     <footer class="footer">© <?= date('Y') ?> RuangAdu · Sistem Pengaduan Layanan Sekolah</footer>
   </main>
 </div>
 <div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php else: ?>
 </main>
<?php endif; ?>
<script src="<?= e(url('assets/js/app.js')) ?>" defer></script>
</body>
</html>
