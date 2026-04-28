<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Layanan<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem">
  <div>
    <h1 class="admin-page-title">Layanan</h1>
    <p class="admin-page-sub">Kelola seluruh layanan Divitama Consulting.</p>
  </div>
  <button class="btn btn-hero">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Tambah Layanan
  </button>
</div>
<div class="table-card">
  <div style="overflow-x:auto">
    <table>
      <thead><tr><th>Nama Layanan</th><th>Kategori</th><th>Harga</th><th>Status</th><th style="text-align:right">Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($layanan as $d): ?>
        <tr>
          <td style="font-weight:600"><?= esc($d['name']) ?></td>
          <td class="text-muted"><?= esc($d['kategori']) ?></td>
          <td><?= esc($d['harga']) ?></td>
          <td><span class="badge badge-emerald"><?= $d['status'] ?></span></td>
          <td style="text-align:right">
            <div style="display:flex;justify-content:flex-end;gap:.5rem">
              <button class="btn btn-ghost btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
              <button class="btn btn-ghost btn-sm btn-destructive"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
