<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Artikel<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem">
  <div>
    <h1 class="admin-page-title">Artikel</h1>
    <p class="admin-page-sub">Kelola artikel &amp; insight Divitama Consulting.</p>
  </div>
  <button class="btn btn-hero">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Tulis Artikel
  </button>
</div>
<div class="table-card">
  <div style="overflow-x:auto">
    <table>
      <thead><tr><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Tanggal</th><th>Status</th><th style="text-align:right">Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($articles as $a):
          $sc = $a['status']==='Terbit' ? 'badge-emerald' : 'badge-amber';
        ?>
        <tr>
          <td style="font-weight:600;max-width:20rem"><?= esc($a['judul']) ?></td>
          <td class="text-muted"><?= esc($a['kategori']) ?></td>
          <td><?= esc($a['penulis']) ?></td>
          <td class="text-muted"><?= esc($a['tanggal']) ?></td>
          <td><span class="badge <?= $sc ?>"><?= $a['status'] ?></span></td>
          <td style="text-align:right">
            <div style="display:flex;justify-content:flex-end;gap:.5rem">
              <button class="btn btn-ghost btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button>
              <button class="btn btn-ghost btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
              <button class="btn btn-ghost btn-sm btn-destructive"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
