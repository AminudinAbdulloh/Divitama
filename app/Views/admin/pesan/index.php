<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Pesan Masuk<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div style="margin-bottom:1.5rem">
  <h1 class="admin-page-title">Pesan Masuk</h1>
  <p class="admin-page-sub">Pesan dari halaman kontak &amp; form pendaftaran.</p>
</div>

<form method="get" action="" style="margin-bottom:1.25rem;display:flex;gap:.75rem;align-items:center;max-width:30rem">
  <div style="position:relative;flex:1">
    <svg style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);pointer-events:none" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="var(--muted-fg)" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <input type="search" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama, email, atau telepon..." style="width:100%;padding:.625rem .75rem .625rem 2.25rem;border:1px solid var(--border);border-radius:var(--radius);background:var(--card);color:var(--foreground);font-size:.875rem;box-sizing:border-box;">
  </div>
  <button type="submit" class="btn btn-outline btn-sm">Cari</button>
  <?php if (!empty($q)): ?><a href="?" class="btn btn-ghost btn-sm">Reset</a><?php endif; ?>
</form>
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

        <p style="margin-top:.5rem;font-size:.875rem;color:var(--muted-fg)"><?= esc($m['pesan']) ?></p>
        <div class="message-meta">
          <span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg><?= esc($m['perusahaan']) ?></span>
          <span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><?= esc($m['email']) ?></span>
          <span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.5a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.18a16 16 0 006.09 6.09l1.71-1.34a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg><?= esc($m['phone']) ?></span>
        </div>
      </div>
      <div style="display:flex;gap:.5rem;flex-shrink:0">
        <form action="<?= base_url('admin/pesan/ubah-status/' . $m['id']) ?>" method="post" style="margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="status" value="Diproses">
          <button class="btn btn-outline btn-sm" type="submit">Balas</button>
        </form>
        <form action="<?= base_url('admin/pesan/ubah-status/' . $m['id']) ?>" method="post" style="margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="status" value="Selesai">
          <button class="btn btn-hero btn-sm" type="submit">Tandai Selesai</button>
        </form>
        <form action="<?= base_url('admin/pesan/hapus/' . $m['id']) ?>" method="post" style="margin:0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini? Tindakan ini tidak dapat dibatalkan.')">
          <?= csrf_field() ?>
          <button class="btn btn-outline btn-sm btn-destructive" type="submit" title="Hapus Pesan">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
          </button>
        </form>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?= render_pagination($currentPage, $totalPages, base_url('admin/pesan'), ['q' => $q], true) ?>

<?= $this->endSection() ?>
