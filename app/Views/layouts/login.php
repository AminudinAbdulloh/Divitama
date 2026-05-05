<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $this->renderSection('title') ?></title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>?v=<?= filemtime(FCPATH . 'css/style.css') ?>">
</head>
<body>
  <main style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;background:var(--muted)">
    <div style="width:100%;max-width:460px">
      <?= $this->renderSection('content') ?>
    </div>
  </main>
</body>
</html>

