<?= view('partials/header', ['title' => 'Layanan - Divitama Consulting', 'description' => 'Layanan konsultasi TI dan sertifikasi.', 'active' => 'layanan']) ?>

<section class="hero" style="padding: 4.6rem 0;">
  <div class="container" style="text-align:center;">
    <span class="pill">Layanan Kami</span>
    <h1>Solusi IT End-to-End</h1>
    <p style="margin-inline:auto;">Dari konsultasi strategis hingga sertifikasi kompetensi - semua kebutuhan TI Anda dalam satu mitra terpercaya.</p>
  </div>
</section>

<section class="section">
  <div class="container grid grid-3">
    <article class="card"><span class="icon">N</span><h3>Konsultan Perencanaan Teknologi Informasi</h3><p>Bantu organisasi menyusun strategi, roadmap, dan tata kelola TI jangka panjang.</p></article>
    <article class="card"><span class="icon">S</span><h3>Konsultan Data Center</h3><p>Perencanaan, desain, audit, dan optimasi data center sesuai kebutuhan operasional.</p></article>
    <article class="card"><span class="icon">L</span><h3>Konsultan Cybersecurity</h3><p>Strategi keamanan siber komprehensif untuk melindungi aset digital Anda.</p></article>
    <article class="card"><span class="icon">A</span><h3>Konsultan ISO Series</h3><p>Pendampingan implementasi dan sertifikasi ISO 9001, ISO 20000-1, dan ISO 27001.</p></article>
    <article class="card"><span class="icon">G</span><h3>Lembaga Pelatihan Kompetensi</h3><p>Pelatihan profesional TI dengan instruktur bersertifikasi nasional dan internasional.</p></article>
    <article class="card"><span class="icon">F</span><h3>Sertifikasi BNSP dan Internasional</h3><p>Lembaga sertifikasi profesi untuk kompetensi nasional (BNSP) dan internasional.</p></article>
  </div>
</section>

<section class="section section-muted">
  <div class="container" style="text-align:center;">
    <h2>Siap memulai proyek bersama kami?</h2>
    <p style="color: var(--muted);">Konsultasikan kebutuhan TI Anda secara gratis dengan tim ahli Divitama.</p>
    <a href="/kontak" class="btn btn-primary">Daftar Sekarang</a>
  </div>
</section>

<?= view('partials/footer') ?>
