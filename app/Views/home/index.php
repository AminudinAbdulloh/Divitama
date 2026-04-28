<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Divitama Consulting — Partner IT Terbaik Anda<?= $this->endSection() ?>
<?= $this->section('description') ?>PT. Dinamika Visitama Indonesia: Konsultan TI, Data Center, Cybersecurity, ISO Series, dan Pelatihan Sertifikasi BNSP.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Hero -->
<section class="hero">
  <div class="hero-bg">
    <img src="<?= base_url('assets/hero-datacenter.jpg') ?>" alt="Modern data center" width="1920" height="1080">
    <div class="hero-overlay"></div>
  </div>
  <div class="hero-content">
    <div class="hero-badge">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
      PT. Dinamika Visitama Indonesia
    </div>
    <h1>Partner <span>IT Terbaik</span> untuk Transformasi Digital Anda</h1>
    <p>Divitama Consulting menghadirkan solusi konsultasi teknologi informasi end-to-end — dari perencanaan TI, data center, cybersecurity, hingga sertifikasi ISO dan pelatihan kompetensi nasional &amp; internasional.</p>
    <div class="hero-btns">
      <a href="<?= base_url('kontak') ?>" class="btn btn-hero btn-lg">Daftar Sekarang &rarr;</a>
      <a href="<?= base_url('layanan') ?>" class="btn btn-outline-light btn-lg">Lihat Layanan</a>
    </div>
  </div>
</section>

<!-- Stats -->
<section class="stats-bar">
  <div class="container">
    <div class="stats-grid">
      <div><div class="stat-value">100+</div><div class="stat-label">Klien Terlayani</div></div>
      <div><div class="stat-value">10+</div><div class="stat-label">Tahun Pengalaman</div></div>
      <div><div class="stat-value">50+</div><div class="stat-label">Sertifikasi BNSP</div></div>
      <div><div class="stat-value">24/7</div><div class="stat-label">Dukungan Konsultasi</div></div>
    </div>
  </div>
</section>

<!-- Services -->
<section class="section">
  <div class="container">
    <div class="text-center">
      <div class="section-tag">Layanan Kami</div>
      <h2 class="section-title">Solusi IT Komprehensif</h2>
      <p class="section-desc">Empat pilar utama layanan konsultasi teknologi informasi untuk mendukung pertumbuhan bisnis Anda.</p>
    </div>
    <div class="services-grid">
      <?php foreach ([
        ['icon'=>'network','title'=>'Perencanaan TI',   'desc'=>'Strategi & roadmap teknologi informasi yang selaras dengan tujuan bisnis Anda.'],
        ['icon'=>'server', 'title'=>'Data Center',      'desc'=>'Desain, audit, dan optimasi data center sesuai standar industri terkini.'],
        ['icon'=>'lock',   'title'=>'Cybersecurity',    'desc'=>'Lindungi aset digital dengan strategi keamanan komprehensif dan proaktif.'],
        ['icon'=>'award',  'title'=>'ISO Series',       'desc'=>'Pendampingan sertifikasi ISO 9001, ISO 20000-1, dan ISO 27001.'],
      ] as $s): ?>
      <div class="service-card">
        <div class="service-icon"><?= icon_svg($s['icon']) ?></div>
        <h3><?= $s['title'] ?></h3>
        <p><?= $s['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:3rem">
      <a href="<?= base_url('layanan') ?>" class="btn btn-outline btn-lg">Pelajari Semua Layanan &rarr;</a>
    </div>
  </div>
</section>

<!-- About -->
<section class="section" style="background:var(--muted)">
  <div class="container">
    <div class="about-grid">
      <div class="about-img">
        <img src="<?= base_url('assets/about-team.jpg') ?>" alt="Tim Divitama Consulting" width="1280" height="960" loading="lazy">
        <div class="about-badge-float">
          <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none" stroke="var(--primary)" stroke-width="1.5" viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
          <div><div class="label">BNSP</div><div class="sub">Tersertifikasi Nasional</div></div>
        </div>
      </div>
      <div>
        <div class="section-tag">Tentang Kami</div>
        <h2 class="section-title">Lebih dari Sekadar Konsultan IT</h2>
        <p class="section-desc">Divitama Consulting bergerak di bidang Teknologi Informasi dengan pengalaman mendampingi perusahaan dari berbagai sektor. Selain layanan konsultasi, kami juga menjadi Lembaga Pelatihan dan Sertifikasi Kompetensi Nasional (BNSP) dan Internasional.</p>
        <ul class="about-list">
          <?php foreach(['Tim konsultan bersertifikasi internasional','Metodologi terbukti & berstandar global','Pendampingan end-to-end hingga sertifikasi','Lembaga pelatihan resmi BNSP'] as $item): ?>
          <li>
            <svg class="check-icon" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span><?= $item ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
        <div style="margin-top:2rem">
          <a href="<?= base_url('kontak') ?>" class="btn btn-hero btn-lg">Hubungi Kami</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="cta-blob" style="width:16rem;height:16rem;left:-5rem;top:2.5rem"></div>
  <div class="cta-blob" style="width:16rem;height:16rem;right:-5rem;bottom:2.5rem"></div>
  <div class="container">
    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" stroke="var(--primary-light)" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    <h2>Apalagi yang Anda tunggu?</h2>
    <p>Hubungi kami dan jadikan Divitama Consulting sebagai Partner IT Terbaik Anda.</p>
    <div class="cta-btns">
      <a href="<?= base_url('kontak') ?>" class="btn btn-hero btn-lg">Daftar Sekarang &rarr;</a>
      <a href="<?= base_url('layanan') ?>" class="btn btn-outline-light btn-lg">Lihat Layanan</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
