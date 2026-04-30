<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Home — Divitama Consulting<?= $this->endSection() ?>
<?= $this->section('description') ?>PT. Dinamika Visitama Indonesia: Konsultan TI, Data Center, Cybersecurity, ISO Series, dan Pelatihan Sertifikasi BNSP.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Hero -->
<section class="hero">
  <div class="hero-bg">
    <img src="<?= get_setting('hero_banner') ?>" alt="Hero Banner" width="1920" height="1080">
    <div class="hero-overlay"></div>
  </div>
  <div class="hero-content">
    <h1><?= get_setting('hero_title') ?></h1>
    <p><?= get_setting('hero_description') ?></p>
    <div class="hero-btns">
      <a href="<?= wa_link() ?>" target="_blank" class="btn btn-hero btn-lg">Hubungi Kami &rarr;</a>
      <a href="<?= base_url('layanan') ?>" class="btn btn-outline-light btn-lg">Lihat Layanan</a>
    </div>
  </div>
</section>

<!-- Stats -->
<!-- <section class="stats-bar">
  <div class="container">
    <div class="stats-grid">
      <div><div class="stat-value">100+</div><div class="stat-label">Klien Terlayani</div></div>
      <div><div class="stat-value">10+</div><div class="stat-label">Tahun Pengalaman</div></div>
      <div><div class="stat-value">50+</div><div class="stat-label">Sertifikasi BNSP</div></div>
      <div><div class="stat-value">24/7</div><div class="stat-label">Dukungan Konsultasi</div></div>
    </div>
  </div>
</section> -->

<!-- About -->
<section class="section" style="background:var(--muted)">
  <div class="container">
    <div class="about-grid">
      <div class="about-img">
        <img src="<?= get_setting('about_image') ?>" alt="Divitama Consulting" width="1280" height="960" loading="lazy">
      </div>
      <div style="align-self: start;">
        <div class="section-tag" style="justify-content: flex-start; margin-bottom: 1.5rem;">Tentang Kami</div>
        <div class="section-desc" style="line-height:1.7"><?= get_setting('about_description') ?></div>
        <div style="margin-top:2rem">
          <a href="<?= base_url('kontak') ?>" class="btn btn-hero btn-lg">Info Selengkapnya</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section class="section">
  <div class="container">
    <div class="text-center">
      <div class="section-tag">Layanan Kami</div>
      <p class="section-desc" style="font-size: 1.125rem; font-weight: 500; margin-bottom: 3.5rem;">Hadir dengan layanan profesional untuk mendukung kebutuhan Anda</p>
    </div>
      <?php if (count($services) > 4): ?>
        <div class="carousel-container" id="homeServicesCarousel">
          <div class="carousel-track" id="servicesTrack">
            <?php foreach ($services as $s): ?>
            <div class="service-card carousel-slide">
              <?php if (!empty($s['poster_image'])): ?>
                <img src="<?= base_url('uploads/poster/' . $s['poster_image']) ?>" alt="<?= esc($s['name']) ?>" class="card-img-full">
              <?php else: ?>
                <div class="card-img-full" style="background:var(--muted); display:flex; align-items:center; justify-content:center; color:var(--muted-fg);">No Image</div>
              <?php endif; ?>
              <h3><?= esc($s['name']) ?></h3>
              <p><?= mb_strimwidth(strip_tags($s['deskripsi']), 0, 120, "...") ?></p>
              <?php if(!empty($s['features_json']) && is_array($s['features_json'])): ?>
              <ul class="service-features-list">
                <?php foreach (array_slice($s['features_json'], 0, 3) as $f): ?>
                <li>
                  <svg class="check-icon" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                  <?= esc($f) ?>
                </li>
                <?php endforeach; ?>
              </ul>
              <?php endif; ?>
              <a href="<?= base_url('layanan/' . $s['id']) ?>" class="btn btn-ghost" style="margin-top:auto;justify-content:center;padding-top:1.25rem;">Selengkapnya &rarr;</a>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="carousel-indicators" id="servicesIndicators">
            <?php 
              $numPages = ceil(count($services) / 4);
              for ($i = 0; $i < $numPages; $i++): 
            ?>
              <button class="carousel-indicator <?= $i === 0 ? 'active' : '' ?>" aria-label="Page <?= $i+1 ?>"></button>
            <?php endfor; ?>
          </div>
        </div>
        <script>
          document.addEventListener('DOMContentLoaded', function() {
            const track = document.getElementById('servicesTrack');
            const indicators = document.querySelectorAll('#servicesIndicators .carousel-indicator');
            
            // Simple indicator update based on scroll position
            track.addEventListener('scroll', () => {
              const scrollRatio = track.scrollLeft / (track.scrollWidth - track.clientWidth);
              const activeIndex = Math.round(scrollRatio * (indicators.length - 1));
              indicators.forEach((ind, i) => {
                ind.classList.toggle('active', i === activeIndex);
              });
            });

            // Click indicators to scroll
            indicators.forEach((ind, i) => {
              ind.addEventListener('click', () => {
                const targetScroll = (track.scrollWidth - track.clientWidth) * (i / (indicators.length - 1 || 1));
                track.scrollTo({ left: targetScroll, behavior: 'smooth' });
              });
            });
          });
        </script>
      <?php else: ?>
        <div class="services-grid">
          <?php foreach ($services as $s): ?>
          <div class="service-card">
            <?php if (!empty($s['poster_image'])): ?>
              <img src="<?= base_url('uploads/poster/' . $s['poster_image']) ?>" alt="<?= esc($s['name']) ?>" class="card-img-full">
            <?php else: ?>
              <div class="card-img-full" style="background:var(--muted); display:flex; align-items:center; justify-content:center; color:var(--muted-fg);">No Image</div>
            <?php endif; ?>
            <h3><?= esc($s['name']) ?></h3>
            <p><?= mb_strimwidth(strip_tags($s['deskripsi']), 0, 120, "...") ?></p>
            <?php if(!empty($s['features_json']) && is_array($s['features_json'])): ?>
            <ul class="service-features-list">
              <?php foreach (array_slice($s['features_json'], 0, 3) as $f): ?>
              <li>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="var(--primary)" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                <?= esc($f) ?>
              </li>
              <?php endforeach; ?>
            </ul>
            <?php endif; ?>
            <a href="<?= base_url('layanan/' . $s['id']) ?>" class="btn btn-ghost" style="margin-top:auto;justify-content:center;padding-top:1.25rem;">Selengkapnya &rarr;</a>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <div class="text-center" style="margin-top:3rem">
      <a href="<?= base_url('layanan') ?>" class="btn btn-outline btn-lg">Pelajari Semua Layanan &rarr;</a>
    </div>
  </div>
</section>

<!-- Artikel Terbaru -->
<section class="section" style="background:var(--muted)">
  <div class="container">
    <div class="text-center">
      <div class="section-tag">Artikel Terbaru</div>
      <p class="section-desc" style="font-size: 1.125rem; font-weight: 500; margin-bottom: 3.5rem;">Temukan informasi terbaru setiap hari</p>
    </div>
    
    <?php if (!empty($articles)): ?>
    <div class="artikel-grid">
      <?php foreach ($articles as $a): ?>
      <article class="artikel-card">
        <?php if (!empty($a['poster'])): ?>
          <img src="<?= base_url('uploads/poster/' . $a['poster']) ?>" alt="<?= esc($a['title']) ?>" class="artikel-thumb" style="width:100%; object-fit:cover; display:block; padding:0;">
        <?php else: ?>
          <div class="artikel-thumb">
            <div style="position:absolute;inset:0;opacity:.2;background:radial-gradient(circle at 30% 30%,white,transparent 60%)"></div>
          </div>
        <?php endif; ?>
        <div class="artikel-body">
          <div class="artikel-date">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <?= esc($a['date']) ?>
          </div>
          <h2><?= esc($a['title']) ?></h2>
          <p><?= esc($a['excerpt']) ?></p>
          <a href="<?= base_url('artikel/' . $a['id']) ?>" class="artikel-read">Baca selengkapnya &rarr;</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:3rem">
      <a href="<?= base_url('artikel') ?>" class="btn btn-outline btn-lg">Lihat Semua Artikel &rarr;</a>
    </div>
    <?php else: ?>
    <div class="text-center text-muted">Belum ada artikel yang diterbitkan.</div>
    <?php endif; ?>
  </div>
</section>

<!-- Clients -->
<section class="section" style="padding: 4rem 0; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
  <div class="container text-center">
    <div class="section-tag">Klien Kami</div>
    <p class="section-desc" style="font-size: 1.125rem; font-weight: 500; margin-bottom: 3.5rem;">Inilah beberapa klien yang sudah bekerja sama dengan kami</p>
    <div style="display:flex; flex-wrap:wrap; justify-content:center; align-items:center; gap:4rem; transition:all 0.3s;">
      <?php if (!empty($clients)): ?>
        <?php foreach ($clients as $c): ?>
          <img src="<?= base_url('uploads/klien/' . $c['logo']) ?>" alt="<?= esc($c['name']) ?>" title="<?= esc($c['name']) ?>" style="max-height:100px; max-width:300px; object-fit:contain;">
        <?php endforeach; ?>
      <?php else: ?>

      <?php endif; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="cta-blob" style="width:16rem;height:16rem;left:-5rem;top:2.5rem"></div>
  <div class="cta-blob" style="width:16rem;height:16rem;right:-5rem;bottom:2.5rem"></div>
  <div class="container">
    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" stroke="var(--primary-light)" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    <h2>Apalagi yang Anda tunggu?</h2>
    <p>Hubungi kami dan jadikan Divitama Consulting sebagai Partner IT Terbaik Anda.</p>
    <div class="cta-btns">
      <a href="<?= base_url('kontak') ?>" class="btn btn-hero btn-lg">Daftar Sekarang &rarr;</a>
      <a href="<?= base_url('layanan') ?>" class="btn btn-outline-light btn-lg">Lihat Layanan</a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
