<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Artikel — Divitama Consulting<?= $this->endSection() ?>
<?= $this->section('description') ?>Wawasan terbaru seputar teknologi informasi, data center, cybersecurity, dan sertifikasi ISO.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero page-hero--artikel">
  <div class="container">
    <div class="tag">Artikel &amp; Wawasan</div>
    <div class="breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="breadcrumb-sep">/</span>
      <span>Artikel</span>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="artikel-grid">
      <?php foreach ($articles as $a): ?>
      <article class="artikel-card">
        <?php if (!empty($a['poster'])): ?>
          <div style="aspect-ratio:4/3; overflow:hidden; width:100%;">
            <img src="<?= base_url('uploads/poster/' . $a['poster']) ?>" alt="<?= esc($a['title']) ?>" class="artikel-thumb" style="width:100%; height:100%; object-fit:cover; display:block;">
          </div>
        <?php else: ?>
          <div class="artikel-thumb" style="aspect-ratio:4/3;">
            <div style="position:absolute;inset:0;opacity:.2;background:radial-gradient(circle at 30% 30%,white,transparent 60%)"></div>
          </div>
        <?php endif; ?>
        <div class="artikel-body">
          <div class="artikel-date">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <?= esc($a['date']) ?>
          </div>
          <h2><?= esc($a['title']) ?></h2>
          <p><?= esc($a['excerpt']) ?></p>
          <a href="<?= base_url('artikel/' . $a['id']) ?>" class="artikel-read">Baca selengkapnya &rarr;</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <?= render_pagination($currentPage, $totalPages, base_url('artikel')) ?>
  </div>
</section>

<?= $this->endSection() ?>
