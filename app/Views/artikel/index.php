<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Artikel — Divitama Consulting<?= $this->endSection() ?>
<?= $this->section('description') ?>Wawasan terbaru seputar teknologi informasi, data center, cybersecurity, dan sertifikasi ISO.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero">
  <div class="container">
    <div class="tag">Insight</div>
    <h1>Artikel &amp; Wawasan</h1>
    <p>Pengetahuan terkini seputar teknologi informasi, keamanan siber, dan sertifikasi industri.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="artikel-grid">
      <?php foreach ($articles as $a): ?>
      <article class="artikel-card">
        <div class="artikel-thumb">
          <div style="position:absolute;inset:0;opacity:.2;background:radial-gradient(circle at 30% 30%,white,transparent 60%)"></div>
          <span class="artikel-cat"><?= esc($a['category']) ?></span>
        </div>
        <div class="artikel-body">
          <div class="artikel-date">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <?= esc($a['date']) ?>
          </div>
          <h2><?= esc($a['title']) ?></h2>
          <p><?= esc($a['excerpt']) ?></p>
          <button class="artikel-read">Baca selengkapnya &rarr;</button>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <div class="text-center" style="margin-top:4rem;background:var(--muted);border:1px solid var(--border);border-radius:1.25rem;padding:3rem">
      <h2 style="font-size:1.5rem;font-weight:800">Butuh konsultasi lebih lanjut?</h2>
      <p class="text-muted" style="margin-top:.75rem">Tim ahli kami siap membantu menjawab pertanyaan TI Anda.</p>
      <div style="margin-top:1.5rem">
        <a href="<?= base_url('kontak') ?>" class="btn btn-hero btn-lg">Hubungi Kami &rarr;</a>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
