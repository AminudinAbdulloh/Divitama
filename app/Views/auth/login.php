<?= $this->extend('layouts/login') ?>
<?= $this->section('title') ?>Login Admin<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="background:#fff;border:1px solid var(--border);border-radius:1rem;box-shadow:var(--shadow-card);padding:2rem">
  <div style="display:flex;align-items:center;gap:.75rem;justify-content:center;margin-bottom:1.25rem">
    <img src="<?= base_url('assets/divitama-logo.png') ?>" alt="Divitama" style="height:3rem;width:auto;border-radius:.5rem">
  </div>

  <h1 style="font-size:1.25rem;font-weight:800;text-align:center">Login Admin</h1>
  <p class="text-muted" style="text-align:center;margin-top:.5rem;font-size:.875rem">Akses panel admin Divitama Consulting.</p>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger" style="margin-top:1rem"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger" style="margin-top:1rem">
      <?= implode('<br>', session()->getFlashdata('errors')) ?>
    </div>
  <?php endif; ?>

  <form action="<?= base_url('/login') ?>" method="post" style="margin-top:1.5rem;display:flex;flex-direction:column;gap:1rem">
    <?= csrf_field() ?>
    <div>
      <label for="email">Email</label>
      <input id="email" name="email" type="email" class="form-control" required placeholder="admin@divitama.co.id" value="<?= old('email') ?>">
    </div>
    <div>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" class="form-control" required placeholder="••••••••" value="">
    </div>
    <button type="submit" class="btn btn-hero btn-lg" style="justify-content:center">
      Masuk
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="13 5 20 12 13 19"/><path d="M20 12H4"/></svg>
    </button>
  </form>
  <p class="text-muted" style="margin-top:1rem;font-size:.75rem;text-align:center">
    Gunakan akun admin yang sudah dibuat di database.
  </p>
</div>
<?= $this->endSection() ?>

