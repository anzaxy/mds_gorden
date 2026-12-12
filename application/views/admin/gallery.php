<div class="card mb-3"><div class="card-body">
<?= form_open_multipart('admin/gallery/upload', array('class' => 'row g-2')) ?>
  <div class="col-12 col-md-4"><input class="form-control" name="title" maxlength="150" placeholder="Keterangan (opsional)"></div>
  <div class="col-12 col-md-5"><input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp" required></div>
  <div class="col-12 col-md-3 d-grid"><button class="btn btn-mds" type="submit">Unggah foto</button></div>
<?= form_close() ?>
</div></div>
<div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-2">
<?php foreach ($rows as $r): ?>
  <div class="col"><div class="card h-100"><img class="gthumb" src="<?= e(upload_url('gallery', $r->image)) ?>" alt="<?= e($r->title) ?>" loading="lazy">
  <div class="card-body p-2"><small class="d-block text-truncate mb-2"><?= e($r->title) ?: '&nbsp;' ?></small>
  <?= form_open('admin/gallery/delete/'.$r->id, array('data-confirm' => 'Hapus foto ini?')) ?><button class="btn btn-sm btn-outline-danger w-100" type="submit">Hapus</button><?= form_close() ?></div></div></div>
<?php endforeach; if (!$rows): ?><p class="text-muted">Belum ada foto.</p><?php endif; ?>
</div>
