<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?><?= esc($artikel['judul']) ?> — Divitama Consulting<?= $this->endSection() ?>
<?= $this->section('description') ?><?= esc(strip_tags(mb_substr($artikel['content'] ?? '', 0, 160))) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero page-hero--artikel">
  <div class="container">
    <div class="tag"><?= esc($artikel['judul']) ?></div>
    <div class="breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('artikel') ?>">Artikel</a>
      <span class="breadcrumb-sep">/</span>
      <span><?= esc(mb_strimwidth($artikel['judul'], 0, 50, '...')) ?></span>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; align-items: start;">
      
      <!-- Main Content -->
      <div>
        <?php if (!empty($artikel['poster_image'])): ?>
          <img src="<?= base_url('uploads/poster/' . $artikel['poster_image']) ?>" alt="<?= esc($artikel['judul']) ?>" style="width:100%; height:auto; aspect-ratio:16/9; object-fit:cover; border-radius:calc(var(--radius)*2); margin-bottom:1.5rem; box-shadow:var(--shadow-card);">
        <?php endif; ?>

        <!-- Metadata -->
        <div style="display:flex; flex-wrap:wrap; gap:1.5rem; align-items:center; color:var(--muted-fg); font-size:0.875rem; font-weight:500; margin-bottom:1.5rem;">
          <!-- Penulis -->
          <div style="display:flex; align-items:center; gap:0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <?= esc($artikel['author_role'] ?? 'Admin') ?>
          </div>
          <!-- Tanggal -->
          <div style="display:flex; align-items:center; gap:0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <?= esc($tanggal) ?>
          </div>
          <!-- Waktu Baca -->
          <?php $readTime = max(1, ceil(str_word_count(strip_tags((string)($artikel['content']??''))) / 200)); ?>
          <div style="display:flex; align-items:center; gap:0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <?= $readTime ?> menit baca
          </div>
        </div>

        <!-- Title -->
        <div style="border-left: 4px solid var(--primary); padding-left: 1rem; margin-bottom: 2rem;">
          <h1 style="font-size: 2rem; font-weight: 800; line-height: 1.2; margin: 0; color:var(--foreground);"><?= esc($artikel['judul']) ?></h1>
        </div>

        <!-- Konten Artikel -->
        <article class="artikel-detail-content">
          <?= $artikel['content'] ?>
        </article>
      </div>

      <!-- Sidebar -->
      <div style="display:flex; flex-direction:column; gap:2rem;">
        
        <!-- Artikel Terbaru -->
        <?php if (!empty($relatedArticles)): ?>
        <div style="padding:1.5rem; border:1px solid var(--border); border-radius:calc(var(--radius)*2); background:var(--card); box-shadow:var(--shadow-card);">
          <h3 style="font-size:1.125rem; font-weight:800; margin-bottom:1.5rem;">Artikel Terbaru</h3>
          <div style="display:flex; flex-direction:column; gap:1.5rem;">
            <?php foreach ($relatedArticles as $ra): 
               $tgl = !empty($ra['published_at']) ? date('d M Y', strtotime($ra['published_at'])) : '-';
            ?>
            <a href="<?= base_url('artikel/' . $ra['id']) ?>" style="display:flex; gap:0.75rem; text-decoration:none; color:inherit; align-items:flex-start;">
              <!-- Thumbnail -->
              <div style="flex-shrink:0; width:80px; aspect-ratio:4/3; overflow:hidden; border-radius:var(--radius); background:var(--muted);">
                <?php if (!empty($ra['poster_image'])): ?>
                  <img src="<?= base_url('uploads/poster/' . $ra['poster_image']) ?>" alt="<?= esc($ra['judul']) ?>" style="width:100%; height:100%; object-fit:cover; display:block;">
                <?php else: ?>
                  <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="var(--muted-fg)" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                  </div>
                <?php endif; ?>
              </div>
              <!-- Info -->
              <div style="flex:1; min-width:0;">
                <h4 style="font-size:0.875rem; font-weight:700; line-height:1.4; margin-bottom:0.25rem; transition:color 0.2s;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='inherit'"><?= esc($ra['judul']) ?></h4>
                <span style="font-size:0.75rem; color:var(--muted-fg);"><?= esc($tgl) ?></span>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
          <div style="margin-top:1.5rem; padding-top:1.25rem; border-top:1px solid var(--border);">
            <a href="<?= base_url('artikel') ?>" class="btn btn-outline btn-sm" style="width:100%; text-align:center; display:block;">Lihat Semua Artikel &rarr;</a>
          </div>
        </div>
        <?php endif; ?>

      </div>

    </div>
  </div>
</section>

<?= $this->endSection() ?>
