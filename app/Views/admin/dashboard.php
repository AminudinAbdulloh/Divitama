<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:.5rem;margin-bottom:1.5rem">
  <div>
    <h1 class="admin-page-title">Dashboard</h1>
    <p class="admin-page-sub">Ringkasan aktivitas Divitama Consulting hari ini.</p>
  </div>
  <span class="badge badge-emerald" style="font-size:.8rem">
    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
    Performa Naik 18%
  </span>
</div>

<!-- Stat Cards -->
<div class="stat-cards" style="margin-bottom:1.5rem">
  <?php
  $accentMap = ['primary'=>'var(--primary)','emerald'=>'#059669','amber'=>'#d97706','rose'=>'#e11d48'];
  $iconSvgs = [
    'primary' => '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>',
    'emerald' => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>',
    'amber'   => '<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/>',
    'rose'    => '<path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>',
  ];
  foreach ($stats as $s):
    $color = $accentMap[$s['accent']];
  ?>
  <div class="stat-card">
    <div class="stat-card-inner">
      <div>
        <p class="stat-card-label"><?= $s['label'] ?></p>
        <p class="stat-card-val"><?= $s['value'] ?></p>
        <p class="stat-card-delta">
          <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
          <?= $s['delta'] ?>
        </p>
      </div>
      <div class="stat-card-icon" style="color:<?= $color ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><?= $iconSvgs[$s['accent']] ?></svg>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem">
  <!-- Recent Messages -->
  <div class="table-card">
    <div class="table-card-header">
      <span class="table-card-title">Pesan Masuk Terbaru</span>
      <span class="badge" style="background:var(--muted);color:var(--muted-fg)"><?= count($recentMessages) ?> pesan</span>
    </div>
    <div style="overflow-x:auto">
      <table>
        <thead><tr>
          <th>Nama</th><th>Perusahaan</th><th>Pesan</th><th>Waktu</th><th>Status</th>
        </tr></thead>
        <tbody>
          <?php foreach ($recentMessages as $m):
            $sc = $m['status']==='Baru' ? 'badge-primary' : ($m['status']==='Diproses' ? 'badge-amber' : 'badge-emerald');
          ?>
          <tr>
            <td style="font-weight:600"><?= esc($m['name']) ?></td>
            <td class="text-muted"><?= esc($m['company']) ?></td>
            <td><?= esc($m['pesan']) ?></td>
            <td style="font-size:.75rem;color:var(--muted-fg)"><?= esc($m['time']) ?></td>
            <td><span class="badge <?= $sc ?>"><?= $m['status'] ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Recent Activities -->
  <div class="table-card">
    <div class="table-card-header"><span class="table-card-title">Aktivitas Terbaru</span></div>
    <div style="padding:0;display:flex;flex-direction:column;">
      <?php foreach ($recentActivities as $act): 
        $icon = $act['type'] === 'artikel' 
          ? '<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/>' 
          : '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>';
        $tagColor = $act['type'] === 'artikel' ? 'badge-amber' : 'badge-emerald';
      ?>
      <div style="display:flex;align-items:center;gap:1rem;padding:1rem 1.25rem;border-bottom:1px solid var(--border-subtle, #f1f1f1)">
        <div style="width:2.25rem;height:2.25rem;border-radius:var(--radius);background:var(--muted);display:flex;align-items:center;justify-content:center;color:var(--muted-fg);flex-shrink:0;">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><?= $icon ?></svg>
        </div>
        <div style="flex:1;min-width:0">
          <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.125rem">
            <span class="badge <?= $tagColor ?>" style="font-size:.625rem;text-transform:uppercase;padding:.125rem .375rem"><?= $act['type'] ?></span>
            <span style="font-size:.75rem;color:var(--muted-fg)"><?= $act['time'] ?></span>
          </div>
          <div style="font-size:.875rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= esc($act['name']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if(empty($recentActivities)): ?>
        <div style="padding:2rem;text-align:center;color:var(--muted-fg);font-size:.875rem">Belum ada aktivitas.</div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
