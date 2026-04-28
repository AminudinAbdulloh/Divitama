<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $this->renderSection('title') ?></title>
  <meta name="description" content="<?= $this->renderSection('description') ?>">
  <?= $this->renderSection('meta') ?>
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

<!-- ── Navbar ── -->
<nav class="navbar">
  <div class="container navbar-inner">
    <a href="<?= base_url('/') ?>" class="navbar-brand">
      <img src="<?= base_url('assets/divitama-logo.jpeg') ?>" alt="Divitama Consulting">
      <div class="navbar-brand-text">
        <div class="name">Divitama</div>
        <div class="sub">Consulting</div>
      </div>
    </a>

    <div class="navbar-links">
      <nav>
        <a href="<?= base_url('/') ?>"        <?= current_url() === base_url('/')        ? 'class="active"' : '' ?>>Home</a>
        <a href="<?= base_url('layanan') ?>"  <?= str_contains(current_url(), '/layanan') ? 'class="active"' : '' ?>>Layanan</a>
        <a href="<?= base_url('artikel') ?>"  <?= str_contains(current_url(), '/artikel') ? 'class="active"' : '' ?>>Artikel</a>
        <a href="<?= base_url('kontak') ?>"   <?= str_contains(current_url(), '/kontak')  ? 'class="active"' : '' ?>>Kontak</a>
      </nav>
      <a href="<?= base_url('kontak') ?>" class="btn btn-hero btn-lg">Daftar Sekarang</a>
    </div>

    <button class="navbar-toggle" onclick="toggleNav()" aria-label="Toggle menu">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
  </div>

  <div class="navbar-mobile" id="navMobile">
    <a href="<?= base_url('/') ?>">Home</a>
    <a href="<?= base_url('layanan') ?>">Layanan</a>
    <a href="<?= base_url('artikel') ?>">Artikel</a>
    <a href="<?= base_url('kontak') ?>">Kontak</a>
    <a href="<?= base_url('kontak') ?>" class="btn btn-hero btn-w-full" style="margin-top:.75rem">Daftar Sekarang</a>
  </div>
</nav>

<!-- ── Content ── -->
<main>
  <?= $this->renderSection('content') ?>
</main>

<!-- ── Footer ── -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div style="display:flex;align-items:center;gap:.75rem;background:#fff;padding:.5rem;border-radius:.5rem;width:fit-content">
          <img src="<?= base_url('assets/divitama-logo.jpeg') ?>" alt="Divitama" style="height:2.5rem">
        </div>
        <p>PT. Dinamika Visitama Indonesia — Partner IT terpercaya untuk konsultasi, sertifikasi, dan pelatihan kompetensi.</p>
      </div>
      <div>
        <h4>Navigasi</h4>
        <ul>
          <li><a href="<?= base_url('/') ?>">Home</a></li>
          <li><a href="<?= base_url('layanan') ?>">Layanan</a></li>
          <li><a href="<?= base_url('artikel') ?>">Artikel</a></li>
          <li><a href="<?= base_url('kontak') ?>">Kontak</a></li>
        </ul>
      </div>
      <div>
        <h4>Layanan</h4>
        <ul>
          <li>Konsultan Perencanaan TI</li>
          <li>Konsultan Data Center</li>
          <li>Konsultan Cybersecurity</li>
          <li>Konsultan ISO Series</li>
          <li>Pelatihan &amp; Sertifikasi BNSP</li>
        </ul>
      </div>
      <div>
        <h4>Kontak</h4>
        <ul>
          <li class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#c0392b" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span>Jakarta, Indonesia</span>
          </li>
          <li class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#c0392b" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.5a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.18a16 16 0 006.09 6.09l1.71-1.34a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            <span>+62 21 0000 0000</span>
          </li>
          <li class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#c0392b" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <span>info@divitama.co.id</span>
          </li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; <?= date('Y') ?> PT. Dinamika Visitama Indonesia. All rights reserved.
    </div>
  </div>
</footer>

<script>
function toggleNav() {
  const m = document.getElementById('navMobile');
  m.classList.toggle('open');
}
</script>
</body>
</html>
