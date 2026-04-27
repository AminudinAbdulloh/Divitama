<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Divitama Consulting') ?></title>
  <meta name="description" content="<?= esc($description ?? 'Divitama Consulting') ?>">
  <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="/site.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a href="/" class="brand">
      <span class="brand-mark">D</span>
      <span>Divitama Consulting</span>
    </a>
    <button class="mobile-toggle" aria-label="menu">☰</button>
    <nav class="nav-links">
      <a href="/" class="<?= ($active ?? '') === 'home' ? 'active' : '' ?>">Home</a>
      <a href="/layanan" class="<?= ($active ?? '') === 'layanan' ? 'active' : '' ?>">Layanan</a>
      <a href="/artikel" class="<?= ($active ?? '') === 'artikel' ? 'active' : '' ?>">Artikel</a>
      <a href="/kontak" class="<?= ($active ?? '') === 'kontak' ? 'active' : '' ?>">Kontak</a>
      <a href="/kontak" class="btn btn-primary">Daftar Sekarang</a>
    </nav>
  </div>
</header>
