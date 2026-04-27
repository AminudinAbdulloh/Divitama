<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Divitama Consulting') ?></title>
    <meta name="description" content="Divitama Consulting - Konsultan, Sertifikasi, dan Pelatihan TI.">
    <link rel="stylesheet" href="<?= base_url('css/site.css') ?>">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a href="<?= site_url('/') ?>" class="brand">
            <span class="brand-mark">DV</span>
            <span>
                <strong>Divitama</strong>
                <small>CONSULTING</small>
            </span>
        </a>
        <nav class="main-nav">
            <a class="<?= ($activePage ?? '') === 'home' ? 'is-active' : '' ?>" href="<?= site_url('/') ?>">Home</a>
            <a class="<?= ($activePage ?? '') === 'layanan' ? 'is-active' : '' ?>" href="<?= site_url('/layanan') ?>">Layanan</a>
            <a class="<?= ($activePage ?? '') === 'artikel' ? 'is-active' : '' ?>" href="<?= site_url('/artikel') ?>">Artikel</a>
            <a class="<?= ($activePage ?? '') === 'kontak' ? 'is-active' : '' ?>" href="<?= site_url('/kontak') ?>">Kontak</a>
            <a class="btn btn-primary" href="<?= site_url('/kontak') ?>">Daftar Sekarang</a>
        </nav>
    </div>
</header>
<main>
    <?= $this->renderSection('content') ?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <div class="brand footer-brand">
                <span class="brand-mark">DV</span>
                <span>
                    <strong>Divitama</strong>
                    <small>CONSULTING</small>
                </span>
            </div>
            <p>PT. Dinamika Visitama Indonesia - Partner IT terpercaya untuk konsultasi, sertifikasi, dan pelatihan kompetensi.</p>
        </div>
        <div>
            <h4>Navigasi</h4>
            <a href="<?= site_url('/') ?>">Home</a>
            <a href="<?= site_url('/layanan') ?>">Layanan</a>
            <a href="<?= site_url('/artikel') ?>">Artikel</a>
            <a href="<?= site_url('/kontak') ?>">Kontak</a>
        </div>
        <div>
            <h4>Layanan</h4>
            <a href="<?= site_url('/layanan') ?>">Konsultan Perencanaan TI</a>
            <a href="<?= site_url('/layanan') ?>">Konsultan Data Center</a>
            <a href="<?= site_url('/layanan') ?>">Konsultan Cybersecurity</a>
            <a href="<?= site_url('/layanan') ?>">Konsultan ISO Series</a>
        </div>
        <div>
            <h4>Kontak</h4>
            <p>Jakarta, Indonesia</p>
            <p>+62 21 0000 0000</p>
            <p>info@divitama.co.id</p>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> PT. Dinamika Visitama Indonesia. All rights reserved.</p>
    </div>
</footer>
</body>
</html>
