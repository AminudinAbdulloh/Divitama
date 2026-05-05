<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $this->renderSection('title') ?></title>
  <meta name="description" content="<?= $this->renderSection('description') ?>">
  <?= $this->renderSection('meta') ?>
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>?v=<?= filemtime(FCPATH . 'css/style.css') ?>">
</head>
<body>

<!-- ── Top Header ── -->
<div class="top-header">
  <div class="container top-header-inner">
    <div class="top-header-left">
      <a href="mailto:<?= get_setting('contact_email') ?>"><?= icon_svg('email', 14) ?> <span><?= get_setting('contact_email') ?></span></a>
      <a href="tel:<?= get_setting('contact_phone') ?>"><?= icon_svg('phone', 14) ?> <span><?= get_setting('contact_phone') ?></span></a>
    </div>
    <div class="top-header-right">
      <?php foreach(['facebook','instagram','tiktok','youtube'] as $s): ?>
        <?php if ($url = get_setting('social_'.$s)): ?>
          <a href="<?= $url ?>" target="_blank" title="<?= ucfirst($s) ?>"><?= icon_svg($s, 14) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ── Navbar ── -->
<nav class="navbar">
  <div class="container navbar-inner">
    <a href="<?= base_url('/') ?>" class="navbar-brand">
      <img src="<?= base_url('assets/divitama-logo.png') ?>" alt="Divitama Consulting">
    </a>

    <div class="navbar-links">
      <nav>
        <a href="<?= base_url('/') ?>"        <?= uri_string() === '' || uri_string() === '/' ? 'class="active"' : '' ?>>Home</a>
        <a href="<?= base_url('layanan') ?>"  <?= str_contains(current_url(), '/layanan') ? 'class="active"' : '' ?>>Layanan</a>
        <a href="<?= base_url('artikel') ?>"  <?= str_contains(current_url(), '/artikel') ? 'class="active"' : '' ?>>Artikel</a>
        <a href="<?= base_url('kontak') ?>"   <?= str_contains(current_url(), '/kontak')  ? 'class="active"' : '' ?>>Kontak</a>
      </nav>
      <a href="<?= wa_link() ?>" target="_blank" class="btn btn-hero btn-lg">Daftar Sekarang</a>
    </div>

    <button class="navbar-toggle" onclick="toggleNav()" aria-label="Toggle menu">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
  </div>

  <div class="navbar-mobile" id="navMobile">
    <a href="<?= base_url('/') ?>" <?= uri_string() === '' || uri_string() === '/' ? 'class="active"' : '' ?>>Home</a>
    <a href="<?= base_url('layanan') ?>" <?= str_contains(current_url(), '/layanan') ? 'class="active"' : '' ?>>Layanan</a>
    <a href="<?= base_url('artikel') ?>" <?= str_contains(current_url(), '/artikel') ? 'class="active"' : '' ?>>Artikel</a>
    <a href="<?= base_url('kontak') ?>" <?= str_contains(current_url(), '/kontak') ? 'class="active"' : '' ?>>Kontak</a>
    <a href="<?= wa_link() ?>" target="_blank" class="btn btn-hero btn-w-full" style="margin-top:.75rem">Daftar Sekarang</a>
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
          <img src="<?= base_url('assets/divitama-logo.png') ?>" alt="Divitama" style="height:2.5rem">
        </div>
        <p><strong><?= get_setting('company_name') ?></strong> — <?= get_setting('company_description') ?></p>
        <div style="margin-top:1.5rem;display:flex;gap:1rem">
          <?php foreach(['facebook','instagram','tiktok','youtube'] as $s): ?>
            <?php if ($url = get_setting('social_'.$s)): ?>
              <a href="<?= $url ?>" target="_blank" style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border-radius:50%;background:rgba(255,255,255,.1);color:#fff;transition:background .2s;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='rgba(255,255,255,.1)'">
                <?= icon_svg($s, 16) ?>
              </a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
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
        <h4>Kontak</h4>
        <ul class="footer-kontak-list">
          <li class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#c0392b" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span><?= get_setting('contact_address') ?></span>
          </li>
          <li class="footer-contact-item footer-contact-phone">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#c0392b" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.5a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.18a16 16 0 006.09 6.09l1.71-1.34a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            <span><?= get_setting('contact_phone') ?></span>
          </li>
          <li class="footer-contact-item footer-contact-email">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#c0392b" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <span><?= get_setting('contact_email') ?></span>
          </li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; <?= date('Y') ?> <?= get_setting('company_name') ?>. All rights reserved.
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
