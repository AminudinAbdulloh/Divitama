<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Edit Pengguna<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem">
  <div>
    <h1 class="admin-page-title">Edit Pengguna</h1>
    <p class="admin-page-sub">Perbarui data akun admin.</p>
  </div>
  <a class="btn btn-ghost" href="<?= base_url('/admin/pengguna') ?>">Kembali</a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger"><?= implode('<br>', session()->getFlashdata('errors')) ?></div>
<?php endif; ?>

<div class="table-card">
  <form action="<?= base_url('/admin/pengguna/update/' . $u['id']) ?>" method="post" style="padding:1.5rem;display:flex;flex-direction:column;gap:1rem">
    <?= csrf_field() ?>

    <div class="form-group">
      <label for="name">Nama</label>
      <input id="name" name="name" class="form-control" required value="<?= esc($u['name']) ?>">
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input id="email" name="email" class="form-control" required type="email" value="<?= esc($u['email']) ?>">
    </div>

    <div class="form-group">
      <label for="role">Role</label>
      <select id="role" name="role" class="form-control">
        <?php $currRole = (string) ($u['role'] ?? 'admin'); ?>
        <option value="admin" <?= $currRole === 'admin' ? 'selected' : '' ?>>admin</option>
      </select>
    </div>

    <div class="form-group">
      <label for="password">Password (opsional)</label>
      <input id="password" name="password" class="form-control" type="password" value="">
    </div>

    <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--border);">
      <a href="<?= base_url('/admin/pengguna') ?>" class="btn btn-outline" style="background:#fff">Batal</a>
      <button type="submit" class="btn btn-hero">Simpan Perubahan</button>
    </div>
  </form>
</div>
<?= $this->endSection() ?>

