<?php if (validation_errors()): ?><div class="alert alert-danger"><?= validation_errors('<div>', '</div>') ?></div><?php endif; ?>
<div class="card mb-4"><div class="card-body">
<?= form_open('admin/settings') ?>
  <?php
  $f = array('company_name' => 'Nama perusahaan', 'tagline' => 'Tagline', 'description' => 'Deskripsi singkat', 'address' => 'Alamat', 'whatsapp' => 'Nomor WhatsApp (contoh 0838-9374-9330)', 'email' => 'Email (opsional)', 'work_hours' => 'Jam operasional (opsional)');
  foreach ($f as $k => $label): ?>
  <div class="mb-3"><label class="form-label" for="<?= $k ?>"><?= e($label) ?></label>
    <input class="form-control" id="<?= $k ?>" name="<?= $k ?>" value="<?= set_value($k, $s[$k]) ?>"></div>
  <?php endforeach; ?>
  <div class="mb-3"><label class="form-label" for="about_text">Profil perusahaan (Tentang Kami)</label>
    <textarea class="form-control" id="about_text" name="about_text" rows="7"><?= set_value('about_text', $s['about_text']) ?></textarea></div>
  <button class="btn btn-mds" type="submit">Simpan</button>
<?= form_close() ?>
</div></div>
<div class="card"><div class="card-header fw-semibold">Ganti password admin</div><div class="card-body">
<?= form_open('admin/settings/password') ?>
  <div class="mb-3"><label class="form-label" for="current">Password lama</label><input class="form-control" type="password" id="current" name="current" autocomplete="current-password" required></div>
  <div class="mb-3"><label class="form-label" for="new">Password baru (min. 6 karakter)</label><input class="form-control" type="password" id="new" name="new" autocomplete="new-password" required></div>
  <div class="mb-3"><label class="form-label" for="confirm">Ulangi password baru</label><input class="form-control" type="password" id="confirm" name="confirm" autocomplete="new-password" required></div>
  <button class="btn btn-navy" type="submit">Ganti password</button>
<?= form_close() ?>
</div></div>
