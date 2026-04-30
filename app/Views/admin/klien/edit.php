<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Edit Klien<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem">
  <a href="<?= base_url('/admin/klien') ?>" class="btn btn-ghost" style="padding:.5rem;margin-left:-.5rem">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
  </a>
  <div>
    <h1 class="admin-page-title">Edit Klien</h1>
    <p class="admin-page-sub">Perbarui nama atau logo klien.</p>
  </div>
</div>

<?php if (session()->getFlashdata('errors')): ?>
  <div style="margin-bottom:1.5rem;padding:1rem;background:rgba(225,29,72,.1);color:var(--primary);border-radius:var(--radius);border:1px solid rgba(225,29,72,.2);">
    <ul style="margin:0;padding-left:1.25rem">
      <?php foreach (session()->getFlashdata('errors') as $error): ?>
        <li><?= esc($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="table-card" style="max-width:40rem;padding:2rem">
  <form action="<?= base_url('/admin/klien/update/' . $klien['id']) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div style="margin-bottom:1.5rem">
      <label for="name" style="display:block;margin-bottom:.5rem;font-weight:600;font-size:.875rem">Nama Perusahaan Klien</label>
      <input type="text" id="name" name="name" required
             value="<?= esc(old('name', $klien['name'])) ?>"
             style="width:100%;padding:.75rem;border:1px solid var(--border);border-radius:var(--radius);background:var(--input-bg,var(--card));color:var(--foreground);font-size:.875rem;box-sizing:border-box;">
    </div>

    <div style="margin-bottom:1rem">
      <label for="logo" style="display:block;margin-bottom:.5rem;font-weight:600;font-size:.875rem">
        Logo Klien <span style="font-weight:400;color:var(--muted-fg)">(opsional — kosongkan jika tidak ingin diganti)</span>
      </label>
      <input type="file" id="logo" name="logo" accept="image/*"
             style="width:100%;padding:.75rem;border:1px solid var(--border);border-radius:var(--radius);background:var(--input-bg,var(--card));color:var(--foreground);font-size:.875rem;box-sizing:border-box;">
      <small style="color:var(--muted-fg);display:block;margin-top:.375rem">Format: JPG, PNG, WEBP, atau SVG. Maks 2 MB.</small>
    </div>

    <?php if (!empty($klien['logo'])): ?>
    <div style="margin-bottom:2rem;padding:.75rem;background:var(--muted);border-radius:var(--radius);">
      <p style="font-size:.75rem;color:var(--muted-fg);margin:0 0 .5rem">Logo saat ini:</p>
      <img src="<?= base_url('uploads/klien/' . $klien['logo']) ?>" alt="<?= esc($klien['name']) ?>" style="max-height:64px;object-fit:contain;">
    </div>
    <?php endif; ?>

    <div style="display:flex;gap:1rem;flex-wrap:wrap">
      <button type="submit" class="btn btn-hero">Simpan Perubahan</button>
      <a href="<?= base_url('/admin/klien') ?>" class="btn btn-ghost">Batal</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
