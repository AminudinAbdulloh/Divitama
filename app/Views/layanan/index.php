<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Layanan — Divitama Consulting<?= $this->endSection() ?>
<?= $this->section('description') ?>Layanan konsultasi TI: Perencanaan TI, Data Center, Cybersecurity, ISO 9001/20000-1/27001, serta Pelatihan & Sertifikasi BNSP.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero">
  <div class="container">
    <div class="tag">Layanan Kami</div>
    <h1>Solusi IT End-to-End</h1>
    <p>Dari konsultasi strategis hingga sertifikasi kompetensi — semua kebutuhan TI Anda dalam satu mitra terpercaya.</p>
  </div>
</section>

<section class="section-lg">
  <div class="container">
    <div class="layanan-grid">
      <?php foreach ($services as $s): ?>
      <div class="layanan-card">
        <div class="layanan-icon"><?= icon_svg($s['icon']) ?></div>
        <h3><?= esc($s['title']) ?></h3>
        <p><?= esc($s['desc']) ?></p>
        <ul class="layanan-features">
          <?php foreach ($s['features'] as $f): ?>
          <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="var(--primary)" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            <?= esc($f) ?>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section style="background:var(--muted);padding:4rem 0">
  <div class="container text-center" style="max-width:50rem">
    <h2 style="font-size:1.75rem;font-weight:800">Siap memulai proyek bersama kami?</h2>
    <p class="text-muted" style="margin-top:.75rem">Konsultasikan kebutuhan TI Anda secara gratis dengan tim ahli Divitama.</p>
    <div style="margin-top:2rem">
      <a href="<?= base_url('kontak') ?>" class="btn btn-hero btn-lg">Daftar Sekarang &rarr;</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
