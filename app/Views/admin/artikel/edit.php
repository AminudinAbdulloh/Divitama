<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Edit Artikel<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem">
  <div>
    <h1 class="admin-page-title">Edit Artikel</h1>
    <p class="admin-page-sub">Perbarui detail artikel/insight.</p>
  </div>
  <a class="btn btn-ghost" href="<?= base_url('/admin/artikel') ?>">Kembali</a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger"><?= implode('<br>', session()->getFlashdata('errors')) ?></div>
<?php endif; ?>

<div class="table-card">
  <form action="<?= base_url('/admin/artikel/update/' . $a['id']) ?>" method="post" enctype="multipart/form-data" style="padding:1.5rem;display:flex;flex-direction:column;gap:1rem">
    <?= csrf_field() ?>

    <div class="form-grid">
      <div class="form-group">
        <label for="judul">Judul</label>
        <input id="judul" name="judul" class="form-control" required value="<?= esc($a['judul']) ?>">
      </div>

      <div class="form-group">
        <label for="poster">Poster/Gambar Utama (Biarkan kosong jika tidak diubah)</label>
        <?php if (!empty($a['poster_image'])): ?>
          <div style="margin-bottom:.5rem">
            <img src="<?= base_url('uploads/poster/' . $a['poster_image']) ?>" style="height:4rem;border-radius:.25rem;object-fit:cover">
          </div>
        <?php endif; ?>
        <input type="file" id="poster" name="poster" class="form-control" accept="image/*">
        <small style="color:var(--muted-fg);display:block;margin-top:.25rem">Format: JPG, JPEG, PNG, WEBP. Maks 2MB.</small>
      </div>
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" class="form-control" required>
          <option value="Draft" <?= ($a['status'] ?? '') === 'Draft' ? 'selected' : '' ?>>Draft</option>
          <option value="Terbit" <?= ($a['status'] ?? '') === 'Terbit' ? 'selected' : '' ?>>Terbit</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label for="content">Konten <span style="color:var(--danger,#e74c3c)">*</span></label>
      <textarea id="content" name="content" class="form-control" rows="16"><?= $a['content'] ?? '' ?></textarea>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--border);">
      <a href="<?= base_url('/admin/artikel') ?>" class="btn btn-outline" style="background:#fff">Batal</a>
      <button type="submit" class="btn btn-hero">Simpan Perubahan</button>
    </div>
  </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
  selector: '#content',
  plugins: [
    'emoticons', 'fullscreen', 'code', 'preview', 'help',
    'lists', 'link', 'image', 'media', 'table',
    'charmap', 'pagebreak', 'nonbreaking', 'wordcount'
  ],
  toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table link image media | fullscreen code preview',
  height: 500,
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
