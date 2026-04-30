<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Edit Layanan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem">
  <div>
    <h1 class="admin-page-title">Edit Layanan</h1>
    <p class="admin-page-sub">Perbarui data layanan Divitama Consulting.</p>
  </div>
  <a class="btn btn-ghost" href="<?= base_url('/admin/layanan') ?>">Kembali</a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger"><?= implode('<br>', session()->getFlashdata('errors')) ?></div>
<?php endif; ?>

<?php
  $featuresText = '';
  if (isset($d['features_json']) && is_array($d['features_json'])) {
      $featuresText = implode("\n", $d['features_json']);
  } elseif (isset($d['features_json']) && is_string($d['features_json'])) {
      $decoded = json_decode($d['features_json'], true);
      if (is_array($decoded)) {
          $featuresText = implode("\n", $decoded);
      }
  }
?>

<div class="table-card">
  <form action="<?= base_url('/admin/layanan/update/' . $d['id']) ?>" method="post" enctype="multipart/form-data" style="padding:1.5rem;display:flex;flex-direction:column;gap:1rem">
    <?= csrf_field() ?>

    <div class="form-group">
      <label for="name">Nama Layanan</label>
      <input id="name" name="name" class="form-control" required value="<?= esc($d['name']) ?>">
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label for="poster">Gambar Poster (opsional, maks 2MB)</label>
        <?php if (!empty($d['poster_image'])): ?>
          <div style="margin-bottom: 0.5rem;">
            <img src="<?= base_url('uploads/poster/' . $d['poster_image']) ?>" alt="Poster" style="max-height: 100px; border-radius: var(--radius);">
          </div>
        <?php endif; ?>
        <input type="file" id="poster" name="poster" class="form-control" accept="image/*">
        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
      </div>

      <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" class="form-control" required>
          <option value="Aktif" <?= ($d['status'] ?? '') === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
          <option value="Nonaktif" <?= ($d['status'] ?? '') === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label for="deskripsi">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat layanan..."><?= esc($d['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
      <label for="features">Fitur (pisahkan per baris)</label>
      <textarea id="features" name="features" class="form-control" rows="5" placeholder="Tambahkan fitur..."><?= esc($featuresText) ?></textarea>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--border);">
      <a href="<?= base_url('/admin/layanan') ?>" class="btn btn-outline" style="background:#fff">Batal</a>
      <button type="submit" class="btn btn-hero">Simpan Layanan</button>
    </div>
  </form>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
  selector: '#deskripsi',
  plugins: [
    'emoticons', 'fullscreen', 'code', 'preview', 'help',
    'lists', 'link', 'image', 'media', 'table',
    'charmap', 'pagebreak', 'nonbreaking', 'wordcount'
  ],
  toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table link image media | fullscreen code preview',
  height: 400,
  menubar: false,
  promotion: false,
  branding: false,
  setup: function(editor) {
    editor.on('keyup change blur', function() {
      editor.save();
    });
  }
});
</script>
<?= $this->endSection() ?>
