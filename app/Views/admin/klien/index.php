<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Klien Kami<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem">
  <div>
    <h1 class="admin-page-title">Klien Kami</h1>
    <p class="admin-page-sub">Kelola daftar logo klien yang ditampilkan di halaman beranda.</p>
  </div>
  <a class="btn btn-hero" href="<?= base_url('/admin/klien/tambah') ?>">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Tambah Klien
  </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success" style="margin-bottom:1.5rem;padding:1rem;background:rgba(16,185,129,.1);color:#10b981;border-radius:var(--radius);border:1px solid rgba(16,185,129,.2);">
    <?= session()->getFlashdata('success') ?>
  </div>
<?php endif; ?>

<form method="get" action="" style="margin-bottom:1.25rem;display:flex;gap:.75rem;align-items:center;max-width:30rem">
  <div style="position:relative;flex:1">
    <svg style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);pointer-events:none" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="var(--muted-fg)" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <input type="search" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama klien..." style="width:100%;padding:.625rem .75rem .625rem 2.25rem;border:1px solid var(--border);border-radius:var(--radius);background:var(--card);color:var(--foreground);font-size:.875rem;box-sizing:border-box;">
  </div>
  <button type="submit" class="btn btn-outline btn-sm">Cari</button>
  <?php if (!empty($q)): ?><a href="?" class="btn btn-ghost btn-sm">Reset</a><?php endif; ?>
</form>

<div class="table-card">
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>Logo</th>
          <th>Nama Klien</th>
          <th>Ditambahkan</th>
          <th style="text-align:right">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($clients)): ?>
        <tr>
          <td colspan="4" style="text-align:center;color:var(--muted-fg);padding:2rem;">Belum ada data klien.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($clients as $c): ?>
          <tr>
            <td>
              <img src="<?= base_url('uploads/klien/' . $c['logo']) ?>" alt="<?= esc($c['name']) ?>" style="height:40px;width:auto;object-fit:contain;background:var(--muted);padding:4px;border-radius:4px;">
            </td>
            <td style="font-weight:600"><?= esc($c['name']) ?></td>
            <td class="text-muted"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
            <td style="text-align:right">
              <div style="display:inline-flex;gap:.5rem;align-items:center;">
                <a href="<?= base_url('/admin/klien/edit/' . $c['id']) ?>" class="btn btn-ghost btn-sm" aria-label="Edit Klien" title="Edit">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </a>
                <form action="<?= base_url('/admin/klien/hapus/' . $c['id']) ?>" method="post" style="margin:0;display:inline-block" onsubmit="return confirm('Hapus klien ini?')">
                  <?= csrf_field() ?>
                  <button class="btn btn-ghost btn-sm btn-destructive" type="submit" aria-label="Hapus Klien" title="Hapus">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= render_pagination($currentPage, $totalPages, base_url('admin/klien'), ['q' => $q], true) ?>

<?= $this->endSection() ?>
