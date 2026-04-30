<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Tambah Layanan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem">
  <div>
    <h1 class="admin-page-title">Tambah Layanan</h1>
    <p class="admin-page-sub">Buat data layanan Divitama Consulting.</p>
  </div>
  <a class="btn btn-ghost" href="<?= base_url('/admin/layanan') ?>">Kembali</a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger"><?= implode('<br>', session()->getFlashdata('errors')) ?></div>
<?php endif; ?>

<div class="table-card">
  <form action="<?= base_url('/admin/layanan/simpan') ?>" method="post" enctype="multipart/form-data" style="padding:1.5rem;display:flex;flex-direction:column;gap:1rem">
    <?= csrf_field() ?>

    <div class="form-group">
      <label for="name">Nama Layanan</label>
      <input id="name" name="name" class="form-control" required value="<?= old('name') ?>">
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label for="poster">Gambar Poster (opsional, maks 2MB)</label>
        <input type="file" id="poster" name="poster" class="form-control" accept="image/*">
      </div>

      <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" class="form-control" required>
          <option value="Aktif" <?= old('status','Aktif') === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
          <option value="Nonaktif" <?= old('status') === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label for="deskripsi">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat layanan..."><?= old('deskripsi') ?></textarea>
    </div>

    <div class="form-group">
      <label for="features">Fitur (pisahkan per baris)</label>
      <textarea id="features" name="features" class="form-control" rows="5" placeholder="IT Master Plan&#10;Tata Kelola TI (COBIT)&#10;..."><?= old('features') ?></textarea>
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
