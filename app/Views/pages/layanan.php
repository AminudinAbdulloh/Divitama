<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="hero hero-small">
    <div class="overlay"></div>
    <div class="container hero-content center">
        <small>Layanan Kami</small>
        <h1>Solusi IT End-to-End</h1>
        <p>Dari konsultasi strategis hingga sertifikasi kompetensi - semua kebutuhan TI Anda dalam satu mitra terpercaya.</p>
    </div>
</section>

<section class="section container">
    <div class="card-grid three">
        <article class="card"><h3>Konsultan Perencanaan Teknologi Informasi</h3><p>Bantu organisasi menyusun strategi, roadmap, dan tata kelola TI yang selaras dengan tujuan bisnis jangka panjang.</p></article>
        <article class="card"><h3>Konsultan Data Center</h3><p>Perencanaan, desain, audit, dan optimasi data center sesuai standar TIA-942 dan kebutuhan operasional.</p></article>
        <article class="card"><h3>Konsultan Cybersecurity</h3><p>Strategi keamanan siber komprehensif untuk melindungi aset digital Anda dari ancaman modern.</p></article>
        <article class="card"><h3>Konsultan ISO Series</h3><p>Pendampingan implementasi dan sertifikasi ISO 9001, ISO 20000-1, dan ISO 27001.</p></article>
        <article class="card"><h3>Lembaga Pelatihan Kompetensi</h3><p>Pelatihan profesional di bidang TI dengan instruktur bersertifikasi nasional dan internasional.</p></article>
        <article class="card"><h3>Sertifikasi BNSP & Internasional</h3><p>Lembaga Sertifikasi Profesi resmi untuk sertifikasi kompetensi nasional (BNSP) dan internasional.</p></article>
    </div>
</section>

<section class="section muted">
    <div class="container center">
        <h2>Siap memulai proyek bersama kami?</h2>
        <p>Konsultasikan kebutuhan TI Anda secara gratis dengan tim ahli Divitama.</p>
        <a href="<?= base_url('/kontak') ?>" class="btn btn-primary">Daftar Sekarang</a>
    </div>
</section>
<?= $this->endSection() ?>
