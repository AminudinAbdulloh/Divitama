<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Tambah Klien<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem">
  <a href="<?= base_url('/admin/klien') ?>" class="btn btn-ghost" style="padding:.5rem;margin-left:-.5rem">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
  </a>
  <div>
    <h1 class="admin-page-title">Tambah Klien Baru</h1>
  </div>
</div>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger" style="margin-bottom:1.5rem;padding:1rem;background:rgba(225,29,72,.1);color:var(--primary);border-radius:var(--radius);border:1px solid rgba(225,29,72,.2);">
    <ul style="margin:0;padding-left:1.25rem">
      <?php foreach (session()->getFlashdata('errors') as $error): ?>
        <li><?= esc($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="table-card" style="max-width:40rem;padding:2rem">
  <form action="<?= base_url('/admin/klien/simpan') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    
    <div class="form-group" style="margin-bottom:1.5rem">
      <label for="name" style="display:block;margin-bottom:.5rem;font-weight:600">Nama Perusahaan Klien</label>
      <input type="text" id="name" name="name" class="form-control" style="width:100%;padding:.75rem;border:1px solid var(--border);border-radius:var(--radius);background:var(--input-bg);color:var(--foreground);" required value="<?= old('name') ?>">
    </div>

    <div class="form-group" style="margin-bottom:2rem">
      <label for="logo" style="display:block;margin-bottom:.5rem;font-weight:600">Logo Klien</label>
      <input type="file" id="logo" name="logo" class="form-control" style="width:100%;padding:.75rem;border:1px solid var(--border);border-radius:var(--radius);background:var(--input-bg);color:var(--foreground);" accept="image/*" required>
      <small style="color:var(--muted-fg);display:block;margin-top:.25rem">Format: JPG, PNG, WEBP, atau SVG. Maks 2MB.</small>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--border);">
      <a href="<?= base_url('/admin/klien') ?>" class="btn btn-outline" style="background:#fff">Batal</a>
      <button type="submit" class="btn btn-hero">Simpan Klien</button>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
