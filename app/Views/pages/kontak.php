<?= view('partials/header', ['title' => 'Kontak - Divitama Consulting', 'description' => 'Hubungi Divitama Consulting.', 'active' => 'kontak']) ?>

<section class="hero" style="padding: 4.6rem 0;">
  <div class="container" style="text-align:center;">
    <span class="pill">Kontak</span>
    <h1>Mari Berkolaborasi</h1>
    <p style="margin-inline:auto;">Hubungi kami dan jadikan Divitama Consulting Partner IT Terbaik Anda.</p>
  </div>
</section>

<section class="section">
  <div class="container grid grid-2">
    <div class="card">
      <h2>Daftar / Konsultasi Sekarang</h2>
      <p style="color: var(--muted);">Lengkapi formulir berikut, tim kami akan menghubungi Anda dalam 1x24 jam.</p>
      <form style="margin-top:1rem;">
        <div class="form-grid">
          <div class="field"><label>Nama Lengkap</label><input type="text" placeholder="Nama Anda"></div>
          <div class="field"><label>Perusahaan</label><input type="text" placeholder="Nama perusahaan"></div>
        </div>
        <div class="form-grid" style="margin-top:1rem;">
          <div class="field"><label>Email</label><input type="email" placeholder="email@perusahaan.com"></div>
          <div class="field"><label>No. Telepon</label><input type="tel" placeholder="+62 8xx xxxx xxxx"></div>
        </div>
        <div class="field" style="margin-top:1rem;">
          <label>Layanan yang diminati</label>
          <select>
            <option>Konsultan Perencanaan TI</option>
            <option>Konsultan Data Center</option>
            <option>Konsultan Cybersecurity</option>
            <option>Konsultan ISO Series</option>
            <option>Pelatihan & Sertifikasi BNSP</option>
            <option>Lainnya</option>
          </select>
        </div>
        <div class="field" style="margin-top:1rem;">
          <label>Pesan</label>
          <textarea rows="5" placeholder="Ceritakan kebutuhan Anda..."></textarea>
        </div>
        <button class="btn btn-primary" type="button" style="margin-top:1rem; width:100%;">Kirim Pesan</button>
      </form>
    </div>
    <div class="card" style="background: var(--gradient-dark); color:#fff;">
      <h3>Informasi Kontak</h3>
      <p style="color: rgba(255,255,255,.7);">Tim Divitama siap melayani pertanyaan dan konsultasi Anda.</p>
      <ul style="list-style:none; padding:0; line-height:1.9;">
        <li>Alamat: Jakarta, Indonesia</li>
        <li>Telepon: +62 21 0000 0000</li>
        <li>Email: info@divitama.co.id</li>
        <li>Jam Operasional: Senin - Jumat, 09.00 - 17.00</li>
      </ul>
      <div class="card" style="margin-top:1rem; background:rgba(255,255,255,.06); border-color:rgba(255,255,255,.15); color:#fff;">
        <strong>Partner IT Terbaik Anda</strong>
        <p style="margin-top:.4rem; color: rgba(255,255,255,.78);">PT. Dinamika Visitama Indonesia - Konsultasi, Sertifikasi dan Pelatihan TI.</p>
      </div>
    </div>
  </div>
</section>

<?= view('partials/footer') ?>
