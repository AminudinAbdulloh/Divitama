<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PT. Dinamika Visitama Indonesia - Konsultan TI, Data Center, Cybersecurity, ISO Series, dan Sertifikasi BNSP.">
    <title><?= esc($title ?? 'Divitama Consulting') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/site.css') ?>">
</head>
<body>
<?= $this->include('partials/navbar') ?>

<main>
    <?= $this->renderSection('content') ?>
</main>

<?= $this->include('partials/footer') ?>

<script>
    const navToggle = document.getElementById('nav-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (navToggle && mobileMenu) {
        navToggle.addEventListener('click', function () {
            mobileMenu.classList.toggle('is-open');
        });
    }
</script>
</body>
</html>
