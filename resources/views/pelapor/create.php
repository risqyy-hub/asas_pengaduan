<section class="page-heading">
  <span class="eyebrow">SUARA ANDA PENTING</span>
  <h1>Buat Pengaduan</h1>
  <p>Ceritakan kendala atau masukan Anda. Petugas akan meninjau pengaduan ini.</p>
</section>

<?php if ($errors): ?>
  <div class="alert alert-danger">
    <i class="bi bi-exclamation-circle"></i>
    <div>
      <?php foreach ($errors as $error): ?>
        <div><?= e($error) ?></div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<section class="glass-card form-card">
  <div class="form-card-heading">
    <span class="form-heading-icon"><i class="bi bi-chat-square-text"></i></span>
    <div>
      <h2>Informasi Pengaduan</h2>
      <p>Lengkapi detail pengaduan Anda dengan jelas.</p>
    </div>
  </div>

  <form method="post" action="<?= e(url('pelapor/pengaduan/buat')) ?>" class="form-stack">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="category_id">Kategori pengaduan <span class="required">*</span></label>
      <select id="category_id" name="category_id" required>
        <option value="">Pilih kategori yang sesuai</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= (int)$category['id'] ?>" <?= (string)($_POST['category_id'] ?? '') === (string)$category['id'] ? 'selected' : '' ?>>
            <?= e($category['nama_kategori']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <small class="field-hint">Pilih kategori yang paling menggambarkan pengaduan Anda.</small>
    </div>

    <div class="form-group">
      <label for="judul">Judul pengaduan <span class="required">*</span></label>
      <input id="judul" name="judul" maxlength="150" value="<?= e($_POST['judul'] ?? '') ?>" placeholder="Contoh: Keran air di toilet lantai dua rusak" required>
      <small class="field-hint">Ringkas dan jelas, maksimal 150 karakter.</small>
    </div>

    <div class="form-group">
      <label for="isi">Deskripsi pengaduan <span class="required">*</span></label>
      <textarea id="isi" name="isi" rows="7" minlength="10" maxlength="10000" placeholder="Jelaskan apa yang terjadi, lokasi, dan informasi lain yang dapat membantu petugas..." required><?= e($_POST['isi'] ?? '') ?></textarea>
      <small class="field-hint">Minimal 10 karakter. Hindari memasukkan informasi pribadi yang sensitif.</small>
    </div>

    <div class="form-actions">
      <a class="btn-glass-outline" href="<?= e(url('pelapor/pengaduan')) ?>">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <button class="btn-aqua" type="submit">
        <i class="bi bi-send"></i> Kirim Pengaduan
      </button>
    </div>
  </form>
</section>
