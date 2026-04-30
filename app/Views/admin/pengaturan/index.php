<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Pengaturan Situs<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:1.5rem">
  <div>
    <h1 class="admin-page-title">Pengaturan Situs</h1>
    <p class="admin-page-sub">Pratinjau informasi umum, hero banner, tentang kami, dan kontak.</p>
  </div>
  <a href="<?= base_url('admin/pengaturan/edit') ?>" class="btn btn-hero" style="display:flex; align-items:center; gap:.5rem">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
    Edit Pengaturan
  </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success" style="margin-bottom:1.5rem;padding:1rem;background:rgba(16,185,129,.1);color:#10b981;border-radius:var(--radius);border:1px solid rgba(16,185,129,.2);">
    <?= session()->getFlashdata('success') ?>
  </div>
<?php endif; ?>

<div style="display:grid; gap:2rem">
  <?php foreach ($groups as $groupName => $settings): ?>
    <div class="table-card" style="padding:1.5rem">
      <h3 style="margin-top:0; margin-bottom:1.5rem; text-transform:capitalize; font-size:1.125rem; border-bottom:1px solid var(--border); padding-bottom:.75rem">
        <?= str_replace('_', ' ', $groupName) ?>
      </h3>
      
      <div style="display:grid; gap:1.5rem">
        <?php foreach ($settings as $s): ?>
          <div class="setting-item">
            <label style="display:block; font-weight:600; font-size:.875rem; color:var(--muted-fg); margin-bottom:.375rem;"><?= esc($s['label']) ?></label>
            
            <div style="padding:.75rem; border:1px solid var(--border); border-radius:var(--radius); background:rgba(0,0,0,0.02); min-height:1.5rem;">
              <?php if ($s['type'] === 'image'): ?>
                 <?php if (!empty($s['value'])): ?>
                  <img src="<?= base_url('uploads/settings/' . $s['value']) ?>" alt="<?= esc($s['label']) ?>" 
                       style="max-width:300px; max-height:180px; object-fit:contain; border-radius:4px; border:1px solid var(--border);">
                <?php else: ?>
                  <span style="color:var(--muted-fg); font-style:italic; font-size:.875rem;">Tidak ada gambar</span>
                <?php endif; ?>
              <?php else: ?>
                <?php if ($s['key'] === 'contact_map' && !empty($s['value'])): ?>
                  <div style="border-radius:4px; overflow:hidden; border:1px solid var(--border); height:250px; background:var(--muted);">
                    <style>iframe { width:100% !important; height:100% !important; border:0; }</style>
                    <?= $s['value'] ?>
                  </div>
                <?php else: ?>
                  <div style="font-size:.9375rem; color:var(--foreground); line-height:1.6; white-space:pre-wrap;"><?= !empty($s['value']) ? esc($s['value']) : '<span style="color:var(--muted-fg); font-style:italic;">Belum diatur</span>' ?></div>
                <?php endif; ?>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
