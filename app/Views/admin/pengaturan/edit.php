<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Edit Pengaturan Situs<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div style="margin-bottom:1.5rem">
  <div style="display:flex; align-items:center; gap:.5rem; margin-bottom:.5rem;">
    <a href="<?= base_url('admin/pengaturan') ?>" style="color:var(--muted-fg); text-decoration:none; font-size:.875rem;">Pengaturan</a>
    <span style="color:var(--muted-fg); font-size:.875rem;">/</span>
    <span style="color:var(--foreground); font-size:.875rem; font-weight:600;">Edit</span>
  </div>
  <h1 class="admin-page-title">Edit Pengaturan Situs</h1>
  <p class="admin-page-sub">Ubah seluruh informasi situs melalui formulir di bawah ini.</p>
</div>

<form action="<?= base_url('/admin/pengaturan/update') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

    <div style="display:grid; gap:2rem">
    <?php if (empty($groups)): ?>
      <div class="table-card" style="padding: 3rem; text-align: center; color: var(--muted-fg);">
        <p>Tidak ada data pengaturan yang dapat diedit saat ini.</p>
        <p style="font-size: .875rem;">Silakan isi data awal melalui database atau seeder.</p>
      </div>
    <?php else: ?>
      <?php foreach ($groups as $groupName => $settings): ?>
        <div class="table-card" style="padding:1.5rem">
          <h3 style="margin-top:0; margin-bottom:1.5rem; text-transform:capitalize; font-size:1.125rem; border-bottom:1px solid var(--border); padding-bottom:.75rem">
            <?= str_replace('_', ' ', $groupName) ?>
          </h3>
          
          <div style="display:grid; gap:1.25rem">
            <?php foreach ($settings as $s): ?>
              <div class="form-group">
                <label style="display:block; margin-bottom:.5rem; font-weight:600; font-size:.875rem"><?= esc($s['label']) ?></label>
                
                <?php if ($s['type'] === 'text'): ?>
                  <input type="text" name="<?= esc($s['key']) ?>" value="<?= esc($s['value']) ?>" 
                         style="width:100%; padding:.625rem; border:1px solid var(--border); border-radius:var(--radius); background:var(--card); color:var(--foreground); font-size:.875rem; box-sizing:border-box;">
                
                <?php elseif ($s['type'] === 'textarea'): ?>
                  <textarea name="<?= esc($s['key']) ?>" rows="5"
                            style="width:100%; padding:.625rem; border:1px solid var(--border); border-radius:var(--radius); background:var(--card); color:var(--foreground); font-size:.875rem; box-sizing:border-box; font-family:inherit; line-height:1.5;"><?= esc($s['value']) ?></textarea>
                
                <?php elseif ($s['type'] === 'image'): ?>
                  <div style="display:flex; align-items:center; gap:1.5rem">
                    <?php if (!empty($s['value'])): ?>
                      <img src="<?= base_url('uploads/settings/' . $s['value']) ?>" alt="<?= esc($s['label']) ?>" 
                           style="width:120px; height:80px; object-fit:cover; border-radius:var(--radius); border:1px solid var(--border); background:var(--muted)">
                    <?php else: ?>
                      <div style="width:120px; height:80px; border-radius:var(--radius); background:var(--muted); display:flex; align-items:center; justify-content:center; color:var(--muted-fg); font-size:.75rem">No Image</div>
                    <?php endif; ?>
                    
                    <div style="flex:1">
                      <input type="file" name="<?= esc($s['key']) ?>" accept="image/*" style="font-size:.875rem">
                      <p style="font-size:.75rem; color:var(--muted-fg); margin-top:.375rem">Format: JPG, PNG, WEBP. Maks 2MB.</p>
                    </div>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div style="margin-top:2rem; bottom:1.5rem; display:flex; justify-content:flex-end; gap:1rem; z-index:10;">
    <a href="<?= base_url('admin/pengaturan') ?>" class="btn btn-outline" style="background:#fff">Batal</a>
    <button type="submit" class="btn btn-hero" style="box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); padding: .875rem 2.5rem;">
      Simpan Semua Perubahan
    </button>
  </div>
</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
  selector: 'textarea[name="about_description"]',
  plugins: [
    'emoticons', 'fullscreen', 'code', 'preview', 'help',
    'lists', 'link', 'image', 'media', 'table',
    'charmap', 'pagebreak', 'nonbreaking', 'wordcount'
  ],
  toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table link image media | fullscreen code preview',
  height: 400,
  menubar: false,
  promotion: false,
  branding: false,
  setup: function(editor) {
    editor.on('keyup change blur', function() {
      editor.save();
    });
  }
});
</script>
<?= $this->endSection() ?>
