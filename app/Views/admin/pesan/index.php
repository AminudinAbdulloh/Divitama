<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Pesan Masuk<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div style="margin-bottom:1.5rem">
  <h1 class="admin-page-title">Pesan Masuk</h1>
  <p class="admin-page-sub">Pesan dari halaman kontak &amp; form pendaftaran.</p>
</div>
<div style="display:flex;flex-direction:column;gap:1rem">
  <?php foreach ($messages as $m):
    $sc = $m['status']==='Baru' ? 'badge-primary' : ($m['status']==='Diproses' ? 'badge-amber' : 'badge-emerald');
  ?>
  <div class="message-card">
    <div class="message-card-body">
      <div style="flex:1;min-width:0">
        <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap">
          <h3 style="font-weight:700"><?= esc($m['nama']) ?></h3>
          <span class="badge <?= $sc ?>"><?= $m['status'] ?></span>
        </div>
        <p style="margin-top:.25rem;font-size:.875rem;font-weight:600;color:var(--primary)"><?= esc($m['subject']) ?></p>
        <p style="margin-top:.5rem;font-size:.875rem;color:var(--muted-fg)"><?= esc($m['pesan']) ?></p>
        <div class="message-meta">
          <span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg><?= esc($m['perusahaan']) ?></span>
          <span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><?= esc($m['email']) ?></span>
          <span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.5a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.18a16 16 0 006.09 6.09l1.71-1.34a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg><?= esc($m['phone']) ?></span>
        </div>
      </div>
      <div style="display:flex;gap:.5rem;flex-shrink:0">
        <button class="btn btn-outline btn-sm">Balas</button>
        <button class="btn btn-hero btn-sm">Tandai Selesai</button>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
