<?= view('partials/header', ['title' => 'Divitama Consulting - Partner IT Terbaik Anda', 'description' => 'Konsultan TI, Data Center, Cybersecurity, ISO, dan BNSP.', 'active' => 'home']) ?>

<section class="hero">
  <div class="container">
    <span class="pill">PT. Dinamika Visitama Indonesia</span>
    <h1>Partner IT Terbaik untuk Transformasi Digital Anda</h1>
    <p>Divitama Consulting menghadirkan solusi konsultasi teknologi informasi end-to-end - dari perencanaan TI, data center, cybersecurity, hingga sertifikasi ISO dan pelatihan kompetensi nasional dan internasional.</p>
    <p style="margin-top: 1.5rem;">
      <a href="/kontak" class="btn btn-primary">Daftar Sekarang</a>
      <a href="/layanan" class="btn btn-outline" style="margin-left:.4rem;">Lihat Layanan</a>
    </p>
  </div>
</section>

<section class="stats">
  <div class="container grid grid-4">
    <div class="stat"><div class="value">100+</div><div class="label">Klien Terlayani</div></div>
    <div class="stat"><div class="value">10+</div><div class="label">Tahun Pengalaman</div></div>
    <div class="stat"><div class="value">50+</div><div class="label">Sertifikasi BNSP</div></div>
    <div class="stat"><div class="value">24/7</div><div class="label">Dukungan Konsultasi</div></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>Solusi IT Komprehensif</h2>
    <p style="color: var(--muted);">Empat pilar utama layanan konsultasi teknologi informasi untuk mendukung pertumbuhan bisnis Anda.</p>
    <div class="grid grid-4" style="margin-top: 1.2rem;">
      <article class="card"><span class="icon">N</span><h3>Perencanaan TI</h3><p>Strategi dan roadmap teknologi informasi yang selaras dengan tujuan bisnis Anda.</p></article>
      <article class="card"><span class="icon">S</span><h3>Data Center</h3><p>Desain, audit, dan optimasi data center sesuai standar industri terkini.</p></article>
      <article class="card"><span class="icon">L</span><h3>Cybersecurity</h3><p>Lindungi aset digital dengan strategi keamanan komprehensif dan proaktif.</p></article>
      <article class="card"><span class="icon">A</span><h3>ISO Series</h3><p>Pendampingan sertifikasi ISO 9001, ISO 20000-1, dan ISO 27001.</p></article>
    </div>
  </div>
</section>

<section class="section section-muted">
  <div class="container grid grid-2">
    <div class="card">
      <h2>Lebih dari Sekadar Konsultan IT</h2>
      <p>Divitama Consulting bergerak di bidang Teknologi Informasi dengan pengalaman mendampingi perusahaan dari berbagai sektor.</p>
      <ul>
        <li>Tim konsultan bersertifikasi internasional</li>
        <li>Metodologi terbukti dan berstandar global</li>
        <li>Pendampingan end-to-end hingga sertifikasi</li>
        <li>Lembaga pelatihan resmi BNSP</li>
      </ul>
      <a href="/kontak" class="btn btn-primary">Hubungi Kami</a>
    </div>
    <div class="card" style="display:grid; place-items:center;">
      <div>
        <h3>BNSP</h3>
        <p>Tersertifikasi Nasional</p>
      </div>
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="container" style="text-align:center;">
    <h2>Apalagi yang Anda tunggu?</h2>
    <p style="color:rgba(255,255,255,.75)">Hubungi kami dan jadikan Divitama Consulting sebagai Partner IT Terbaik Anda.</p>
    <p style="margin-top: 1rem;">
      <a href="/kontak" class="btn btn-primary">Daftar Sekarang</a>
      <a href="/layanan" class="btn btn-outline" style="margin-left:.4rem;">Lihat Layanan</a>
    </p>
  </div>
</section>

<?= view('partials/footer') ?>
