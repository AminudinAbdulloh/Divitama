<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="hero hero-small">
    <div class="overlay"></div>
    <div class="container hero-content center">
        <small>Kontak</small>
        <h1>Mari Berkolaborasi</h1>
        <p>Hubungi kami dan jadikan Divitama Consulting Partner IT Terbaik Anda.</p>
    </div>
</section>

<section class="section container">
    <div class="contact-grid">
        <div class="contact-form card">
            <h2>Daftar / Konsultasi Sekarang</h2>
            <p>Lengkapi formulir berikut, tim kami akan menghubungi Anda dalam 1x24 jam.</p>
            <form>
                <div class="form-row">
                    <label>Nama Lengkap<input type="text" placeholder="Nama Anda"></label>
                    <label>Perusahaan<input type="text" placeholder="Nama perusahaan"></label>
                </div>
                <div class="form-row">
                    <label>Email<input type="email" placeholder="email@perusahaan.com"></label>
                    <label>No. Telepon<input type="text" placeholder="+62 8xx xxxx xxxx"></label>
                </div>
                <label>Layanan yang Diminati
                    <select>
                        <option>Konsultan Perencanaan TI</option>
                        <option>Konsultan Data Center</option>
                        <option>Konsultan Cybersecurity</option>
                        <option>Konsultan ISO Series</option>
                        <option>Pelatihan & Sertifikasi BNSP</option>
                        <option>Lainnya</option>
                    </select>
                </label>
                <label>Pesan<textarea rows="5" placeholder="Ceritakan kebutuhan Anda..."></textarea></label>
                <button type="button" class="btn btn-primary full">Kirim Pesan</button>
            </form>
        </div>
        <aside class="contact-info">
            <h3>Informasi Kontak</h3>
            <p>Tim Divitama siap melayani pertanyaan dan konsultasi Anda.</p>
            <ul>
                <li><strong>Alamat</strong><span>Jakarta, Indonesia</span></li>
                <li><strong>Telepon</strong><span>+62 21 0000 0000</span></li>
                <li><strong>Email</strong><span>info@divitama.co.id</span></li>
                <li><strong>Jam Operasional</strong><span>Senin - Jumat, 09.00 - 17.00</span></li>
            </ul>
            <div class="info-card">
                <strong>Partner IT Terbaik Anda</strong>
                <p>PT. Dinamika Visitama Indonesia - Konsultasi, Sertifikasi & Pelatihan TI.</p>
            </div>
        </aside>
    </div>
</section>
<?= $this->endSection() ?>
