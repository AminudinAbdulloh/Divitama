<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="hero hero-home">
    <div class="overlay"></div>
    <div class="container hero-content">
        <span class="pill">PT. Dinamika Visitama Indonesia</span>
        <h1>Partner <span>IT Terbaik</span> untuk Transformasi Digital Anda</h1>
        <p>Divitama Consulting menghadirkan solusi konsultasi teknologi informasi end-to-end - dari perencanaan TI, data center, cybersecurity, hingga sertifikasi ISO dan pelatihan kompetensi nasional & internasional.</p>
        <div class="actions">
            <a href="<?= base_url('/kontak') ?>" class="btn btn-primary">Daftar Sekarang</a>
            <a href="<?= base_url('/layanan') ?>" class="btn btn-outline">Lihat Layanan</a>
        </div>
    </div>
</section>

<section class="stats">
    <div class="container stats-grid">
        <div><strong>100+</strong><span>Klien Terlayani</span></div>
        <div><strong>10+</strong><span>Tahun Pengalaman</span></div>
        <div><strong>50+</strong><span>Sertifikasi BNSP</span></div>
        <div><strong>24/7</strong><span>Dukungan Konsultasi</span></div>
    </div>
</section>

<section class="section container">
    <div class="section-title">
        <small>Layanan Kami</small>
        <h2>Solusi IT Komprehensif</h2>
        <p>Empat pilar utama layanan konsultasi teknologi informasi untuk mendukung pertumbuhan bisnis Anda.</p>
    </div>
    <div class="card-grid four">
        <article class="card"><h3>Perencanaan TI</h3><p>Strategi & roadmap teknologi informasi yang selaras dengan tujuan bisnis Anda.</p></article>
        <article class="card"><h3>Data Center</h3><p>Desain, audit, dan optimasi data center sesuai standar industri terkini.</p></article>
        <article class="card"><h3>Cybersecurity</h3><p>Lindungi aset digital dengan strategi keamanan komprehensif dan proaktif.</p></article>
        <article class="card"><h3>ISO Series</h3><p>Pendampingan sertifikasi ISO 9001, ISO 20000-1, dan ISO 27001.</p></article>
    </div>
    <div class="center mt-24"><a href="<?= base_url('/layanan') ?>" class="btn btn-outline">Pelajari Semua Layanan</a></div>
</section>

<section class="section muted">
    <div class="container about-grid">
        <div class="image-mock"></div>
        <div>
            <small>Tentang Kami</small>
            <h2>Lebih dari Sekadar Konsultan IT</h2>
            <p>Divitama Consulting bergerak di bidang Teknologi Informasi dengan pengalaman mendampingi perusahaan dari berbagai sektor. Selain layanan konsultasi, kami juga menjadi Lembaga Pelatihan dan Sertifikasi Kompetensi Nasional (BNSP) dan Internasional.</p>
            <ul class="check-list">
                <li>Tim konsultan bersertifikasi internasional</li>
                <li>Metodologi terbukti & berstandar global</li>
                <li>Pendampingan end-to-end hingga sertifikasi</li>
                <li>Lembaga pelatihan resmi BNSP</li>
            </ul>
            <a href="<?= base_url('/kontak') ?>" class="btn btn-primary">Hubungi Kami</a>
        </div>
    </div>
</section>

<section class="cta-dark">
    <div class="container center">
        <h2>Apalagi yang Anda tunggu?</h2>
        <p>Hubungi kami dan jadikan Divitama Consulting sebagai Partner IT Terbaik Anda.</p>
        <div class="actions center">
            <a href="<?= base_url('/kontak') ?>" class="btn btn-primary">Daftar Sekarang</a>
            <a href="<?= base_url('/layanan') ?>" class="btn btn-outline-light">Lihat Layanan</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
