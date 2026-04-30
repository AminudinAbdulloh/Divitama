<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Kontak — Divitama Consulting<?= $this->endSection() ?>
<?= $this->section('description') ?>Hubungi PT. Dinamika Visitama Indonesia untuk konsultasi TI, sertifikasi ISO, dan pelatihan kompetensi BNSP.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="page-hero page-hero--kontak">
  <div class="container">
    <div class="tag">Kontak</div>
    <div class="breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="breadcrumb-sep">/</span>
      <span>Kontak</span>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger"><?= implode('<br>', session()->getFlashdata('errors')) ?></div>
    <?php endif; ?>

    <div class="kontak-grid">
      <!-- Form -->
      <div class="kontak-form-card">
        <div class="kontak-form-title">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="var(--primary)" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
          <h2>Hubungi Kami</h2>
        </div>
        <p class="text-muted" style="margin-top:.5rem;font-size:.875rem">Kirim pesan Anda menggunakan formulir di bawah</p>

        <form action="<?= base_url('kontak/kirim') ?>" method="post" style="margin-top:2rem;display:flex;flex-direction:column;gap:1.25rem">
          <?= csrf_field() ?>
          <div class="form-grid">
            <div class="form-group">
              <label for="nama">Nama Lengkap</label>
              <input class="form-control" id="nama" name="nama" required placeholder="Nama Anda" value="<?= old('nama') ?>">
            </div>
            <div class="form-group">
              <label for="perusahaan">Perusahaan</label>
              <input class="form-control" id="perusahaan" name="perusahaan" placeholder="Nama perusahaan" value="<?= old('perusahaan') ?>">
            </div>
          </div>
          <div class="form-grid">
            <div class="form-group">
              <label for="email">Email</label>
              <input class="form-control" id="email" name="email" type="email" required placeholder="email@perusahaan.com" value="<?= old('email') ?>">
            </div>
            <div class="form-group">
              <label for="telepon">No. Telepon</label>
              <input class="form-control" id="telepon" name="telepon" type="tel" placeholder="+62 8xx xxxx xxxx" value="<?= old('telepon') ?>">
            </div>
          </div>

          <div class="form-group">
            <label for="pesan">Pesan</label>
            <textarea class="form-control" id="pesan" name="pesan" rows="5" placeholder="Ceritakan kebutuhan Anda..."><?= old('pesan') ?></textarea>
          </div>
          <button type="submit" class="btn btn-hero btn-lg btn-w-full">
            Kirim Pesan
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          </button>
        </form>
      </div>

      <!-- Info -->
      <div class="kontak-info-card">
        <h3>Informasi Kontak</h3>
        <p style="margin-top:.5rem;font-size:.875rem;color:rgba(255,255,255,.7)">Divitama siap melayani pertanyaan dan konsultasi Anda.</p>
        <div style="margin-top:2rem;display:flex;flex-direction:column;gap:1.5rem">
          <div class="kontak-info-item">
            <div class="kontak-info-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div>
              <div class="kontak-info-label">Alamat</div>
              <div class="kontak-info-value"><?= get_setting('contact_address') ?></div>
            </div>
          </div>
          <div class="kontak-info-item">
            <div class="kontak-info-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.5a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.18a16 16 0 006.09 6.09l1.71-1.34a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            </div>
            <div>
              <div class="kontak-info-label">Telepon</div>
              <div class="kontak-info-value"><?= get_setting('contact_phone') ?></div>
            </div>
          </div>
          <div class="kontak-info-item">
            <div class="kontak-info-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div>
              <div class="kontak-info-label">Email</div>
              <div class="kontak-info-value"><?= get_setting('contact_email') ?></div>
            </div>
          </div>
        </div>
        <div style="margin-top:2.5rem;border:1px solid rgba(255,255,255,.1);background:rgba(255,255,255,.05);border-radius:.75rem;padding:1.25rem">
          <div style="font-size:.875rem;font-weight:700">WhatsApp Center</div>
          <p style="margin-top:.25rem;font-size:.75rem;color:rgba(255,255,255,.7)">Chat kami sekarang: <a href="https://wa.me/<?= get_setting('contact_whatsapp') ?>" target="_blank" style="color:#2ecc71;font-weight:600">Klik di sini</a></p>
        </div>
      </div>
    </div>
    <!-- Map Section -->
    <?php if ($map = get_setting('contact_map')): ?>
    <div style="margin-top:4rem; border-radius:var(--radius); overflow:hidden; border:1px solid var(--border); height:450px; background:var(--muted); box-shadow:var(--shadow-card);">
      <style>
        .google-map-wrap iframe { width:100% !important; height:450px !important; border:0 !important; display:block; }
      </style>
      <div class="google-map-wrap">
        <?= $map ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
