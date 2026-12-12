<div class="row row-cols-2 row-cols-lg-4 g-2 g-lg-3 mb-4">
  <div class="col"><a class="stat" href="<?= site_url('admin/products') ?>"><b><?= (int) $n_products ?></b><span>Produk</span></a></div>
  <div class="col"><a class="stat" href="<?= site_url('admin/categories') ?>"><b><?= (int) $n_cats ?></b><span>Kategori</span></a></div>
  <div class="col"><a class="stat" href="<?= site_url('admin/gallery') ?>"><b><?= (int) $n_gallery ?></b><span>Foto galeri</span></a></div>
  <div class="col"><a class="stat" href="<?= site_url('admin/messages') ?>"><b><?= (int) $unread ?></b><span>Pesan baru (<?= (int) $n_messages ?> total)</span></a></div>
</div>
<div class="card"><div class="card-header fw-semibold">Pesan terbaru</div>
<ul class="list-group list-group-flush">
<?php foreach ($latest as $m): ?>
  <li class="list-group-item"><b><?= e($m->name) ?></b> <small class="text-muted"><?= e($m->created_at) ?></small><div class="text-truncate"><?= e($m->message) ?></div></li>
<?php endforeach; if (!$latest): ?><li class="list-group-item text-muted">Belum ada pesan.</li><?php endif; ?>
</ul></div>
<div class="d-grid d-sm-flex gap-2 mt-4">
  <a class="btn btn-mds" href="<?= site_url('admin/products/add') ?>">Tambah produk</a>
  <a class="btn btn-navy" href="<?= site_url('admin/gallery') ?>">Unggah foto galeri</a>
</div>
