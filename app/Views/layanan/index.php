<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Layanan — Divitama Consulting<?= $this->endSection() ?>
<?= $this->section('description') ?>Layanan konsultasi TI: Perencanaan TI, Data Center, Cybersecurity, ISO 9001/20000-1/27001, serta Pelatihan & Sertifikasi BNSP.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero page-hero--layanan">
  <div class="container">
    <div class="tag">Layanan Kami</div>
    <div class="breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="breadcrumb-sep">/</span>
      <span>Layanan</span>
    </div>
  </div>
</section>

<section class="section-lg">
  <div class="container">
    <div class="layanan-grid">
      <?php foreach ($services as $s): ?>
      <div class="layanan-card">
        <?php if (!empty($s['poster'])): ?>
          <img src="<?= base_url('uploads/poster/' . $s['poster']) ?>" alt="<?= esc($s['title']) ?>" class="card-img-full">
        <?php else: ?>
          <div class="card-img-full" style="background:var(--muted); display:flex; align-items:center; justify-content:center; color:var(--muted-fg);">No Image</div>
        <?php endif; ?>
        <h3><?= esc($s['title']) ?></h3>
        <p><?= esc($s['desc']) ?></p>
        <ul class="layanan-features">
          <?php foreach ($s['features'] as $f): ?>
          <li>
            <svg class="check-icon" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <?= esc($f) ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <a href="<?= base_url('layanan/' . $s['id']) ?>" class="btn btn-ghost" style="margin-top:1.25rem;justify-content:center">Selengkapnya &rarr;</a>
      </div>
      <?php endforeach; ?>
    </div>
    
    <?= render_pagination($currentPage, $totalPages, base_url('layanan')) ?>
  </div>
</section>



<?= $this->endSection() ?>
