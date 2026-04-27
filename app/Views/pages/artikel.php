<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="hero hero-small">
    <div class="overlay"></div>
    <div class="container hero-content center">
        <small>Insight</small>
        <h1>Artikel & Wawasan</h1>
        <p>Pengetahuan terkini seputar teknologi informasi, keamanan siber, dan sertifikasi industri.</p>
    </div>
</section>

<section class="section container">
    <div class="card-grid three">
        <article class="card article"><span class="tag">Cybersecurity</span><h3>5 Strategi Cybersecurity Esensial untuk Perusahaan Indonesia</h3><p>Pendekatan praktis untuk melindungi aset digital perusahaan dari ancaman siber yang terus berkembang.</p></article>
        <article class="card article"><span class="tag">Data Center</span><h3>Tren Modernisasi Data Center di Era Hybrid Cloud</h3><p>Bagaimana mengoptimalkan investasi data center sambil mengadopsi cloud secara bertahap.</p></article>
        <article class="card article"><span class="tag">ISO 27001</span><h3>Panduan Implementasi ISO 27001 untuk Pemula</h3><p>Langkah praktis memulai sistem manajemen keamanan informasi sesuai ISO 27001.</p></article>
        <article class="card article"><span class="tag">Sertifikasi BNSP</span><h3>Mengapa Sertifikasi BNSP Penting untuk Karir IT Anda</h3><p>Manfaat sertifikasi kompetensi nasional dalam meningkatkan daya saing profesional TI.</p></article>
        <article class="card article"><span class="tag">Perencanaan TI</span><h3>Menyusun IT Master Plan yang Selaras dengan Strategi Bisnis</h3><p>Kerangka kerja praktis untuk menyusun rencana induk TI yang mendukung pertumbuhan bisnis.</p></article>
        <article class="card article"><span class="tag">ISO 20000-1</span><h3>Manfaat ISO 20000-1 untuk Manajemen Layanan TI</h3><p>Bagaimana standar internasional ini meningkatkan kualitas layanan TI organisasi Anda.</p></article>
    </div>

    <div class="consult-box center">
        <h2>Butuh konsultasi lebih lanjut?</h2>
        <p>Tim ahli kami siap membantu menjawab pertanyaan TI Anda.</p>
        <a href="<?= base_url('/kontak') ?>" class="btn btn-primary">Hubungi Kami</a>
    </div>
</section>
<?= $this->endSection() ?>
