<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?><?= esc($service['name']) ?> — Divitama Consulting<?= $this->endSection() ?>
<?= $this->section('description') ?><?= esc(strip_tags($service['deskripsi'] ?? '')) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero page-hero--layanan">
  <div class="container">
    <div class="tag"><?= esc($service['name']) ?></div>
    <div class="breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('layanan') ?>">Layanan</a>
      <span class="breadcrumb-sep">/</span>
      <span><?= esc($service['name']) ?></span>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; align-items: start;">
      
      <!-- Main Content -->
      <div>
        <?php if (!empty($service['poster_image'])): ?>
          <img src="<?= base_url('uploads/poster/' . $service['poster_image']) ?>" alt="<?= esc($service['name']) ?>" style="width:100%; aspect-ratio:16/9; object-fit:cover; border-radius:calc(var(--radius)*2); margin-bottom:2.5rem; box-shadow:var(--shadow-card);">
        <?php endif; ?>

        <h2 style="font-size:1.5rem; font-weight:800; margin-bottom:1rem;"><?= esc($service['name']) ?></h2>
        <div style="color:var(--muted-fg); line-height:1.7; margin-bottom:3rem;">
          <p><?= esc($service['deskripsi'] ?? '') ?></p>
        </div>

        <?php if (! empty($features)): ?>
        <h2 style="font-size:1.5rem; font-weight:800; margin-bottom:1.5rem;">Cakupan Layanan</h2>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <?php foreach ($features as $f): ?>
          <div style="display:flex; align-items:center; gap:0.75rem; padding:1rem; border:1px solid var(--border); border-radius:var(--radius); background:var(--card);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#e11d48" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span style="font-size:0.875rem; font-weight:600;"><?= esc($f) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Sidebar -->
      <div style="display:flex; flex-direction:column; gap:2rem;">
        <!-- CTA -->
        <div class="detail-cta-box" style="margin:0; text-align:left; padding:1.25rem;">
          <h3 style="font-size:1.25rem; font-weight:700; margin-bottom:0.5rem; color:#fff;">Tertarik dengan layanan ini?</h3>
          <p style="font-size:0.875rem; margin-bottom:1.5rem; color:rgba(255,255,255,0.8);">Diskusikan kebutuhan spesifik Anda dengan tim ahli kami.</p>
          <a href="<?= base_url('kontak') ?>" class="btn" style="background:#e11d48; color:#fff; border:none; width:100%; justify-content:center;">Daftar Sekarang &rarr;</a>
        </div>

        <!-- Layanan Lainnya -->
        <?php if (!empty($otherServices)): ?>
        <div style="padding:1.25rem; border:1px solid var(--border); border-radius:calc(var(--radius)*2); background:var(--card); box-shadow:var(--shadow-card);">
          <h3 style="font-size:1.125rem; font-weight:800; margin-bottom:1.25rem;">Layanan Lainnya</h3>
          <div style="display:flex; flex-direction:column; gap:1rem;">
            <?php foreach ($otherServices as $os): ?>
            <a href="<?= base_url('layanan/' . $os['id']) ?>" style="display:flex; align-items:center; gap:1rem; text-decoration:none; color:inherit;">
              <?php if (!empty($os['poster_image'])): ?>
                <img src="<?= base_url('uploads/poster/' . $os['poster_image']) ?>" alt="<?= esc($os['name']) ?>" style="width:3rem; height:3rem; border-radius:var(--radius); object-fit:cover; flex-shrink:0;">
              <?php else: ?>
                <div style="width:3rem; height:3rem; border-radius:var(--radius); background:var(--muted); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="var(--muted-fg)" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                </div>
              <?php endif; ?>
              <span style="font-size:0.875rem; font-weight:600; line-height:1.2; transition:color 0.2s;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='inherit'"><?= esc($os['name']) ?></span>
            </a>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<?= $this->endSection() ?>
