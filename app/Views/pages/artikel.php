<?= view('partials/header', ['title' => 'Artikel - Divitama Consulting', 'description' => 'Wawasan terbaru seputar TI.', 'active' => 'artikel']) ?>

<section class="hero" style="padding: 4.6rem 0;">
  <div class="container" style="text-align:center;">
    <span class="pill">Insight</span>
    <h1>Artikel dan Wawasan</h1>
    <p style="margin-inline:auto;">Pengetahuan terkini seputar teknologi informasi, keamanan siber, dan sertifikasi industri.</p>
  </div>
</section>

<section class="section">
  <div class="container grid grid-3">
    <article class="card"><h3>5 Strategi Cybersecurity Esensial untuk Perusahaan Indonesia</h3><p>12 Apr 2026 - Pendekatan praktis melindungi aset digital dari ancaman siber.</p></article>
    <article class="card"><h3>Tren Modernisasi Data Center di Era Hybrid Cloud</h3><p>5 Apr 2026 - Optimasi investasi data center sambil mengadopsi cloud.</p></article>
    <article class="card"><h3>Panduan Implementasi ISO 27001 untuk Pemula</h3><p>28 Mar 2026 - Langkah praktis memulai sistem manajemen keamanan informasi.</p></article>
    <article class="card"><h3>Mengapa Sertifikasi BNSP Penting untuk Karir IT Anda</h3><p>20 Mar 2026 - Manfaat sertifikasi kompetensi nasional untuk profesional TI.</p></article>
    <article class="card"><h3>Menyusun IT Master Plan yang Selaras dengan Strategi Bisnis</h3><p>12 Mar 2026 - Kerangka kerja praktis untuk rencana induk TI.</p></article>
    <article class="card"><h3>Manfaat ISO 20000-1 untuk Manajemen Layanan TI</h3><p>1 Mar 2026 - Standar internasional untuk meningkatkan kualitas layanan TI.</p></article>
  </div>

  <div class="container" style="margin-top:2rem;">
    <div class="card" style="text-align:center; background:#f8fafc;">
      <h2>Butuh konsultasi lebih lanjut?</h2>
      <p style="color: var(--muted);">Tim ahli kami siap membantu menjawab pertanyaan TI Anda.</p>
      <a href="/kontak" class="btn btn-primary">Hubungi Kami</a>
    </div>
  </div>
</section>

<?= view('partials/footer') ?>
