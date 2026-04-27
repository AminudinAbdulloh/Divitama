<?php $uri = uri_string(); ?>
<header class="site-header">
    <div class="container nav-wrap">
        <a href="<?= base_url('/') ?>" class="brand">
            <span class="brand-logo">DV</span>
            <span class="brand-text">
                <strong>Divitama</strong>
                <small>Consulting</small>
            </span>
        </a>

        <nav class="desktop-nav">
            <a class="<?= $uri === '' ? 'active' : '' ?>" href="<?= base_url('/') ?>">Home</a>
            <a class="<?= $uri === 'layanan' ? 'active' : '' ?>" href="<?= base_url('/layanan') ?>">Layanan</a>
            <a class="<?= $uri === 'artikel' ? 'active' : '' ?>" href="<?= base_url('/artikel') ?>">Artikel</a>
            <a class="<?= $uri === 'kontak' ? 'active' : '' ?>" href="<?= base_url('/kontak') ?>">Kontak</a>
            <a class="btn btn-primary" href="<?= base_url('/kontak') ?>">Daftar Sekarang</a>
        </nav>

        <button id="nav-toggle" class="nav-toggle" aria-label="Toggle menu">Menu</button>
    </div>

    <nav id="mobile-menu" class="mobile-nav">
        <a class="<?= $uri === '' ? 'active' : '' ?>" href="<?= base_url('/') ?>">Home</a>
        <a class="<?= $uri === 'layanan' ? 'active' : '' ?>" href="<?= base_url('/layanan') ?>">Layanan</a>
        <a class="<?= $uri === 'artikel' ? 'active' : '' ?>" href="<?= base_url('/artikel') ?>">Artikel</a>
        <a class="<?= $uri === 'kontak' ? 'active' : '' ?>" href="<?= base_url('/kontak') ?>">Kontak</a>
        <a class="btn btn-primary full" href="<?= base_url('/kontak') ?>">Daftar Sekarang</a>
    </nav>
</header>
