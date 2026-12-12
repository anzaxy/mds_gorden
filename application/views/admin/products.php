<div class="d-flex flex-column flex-sm-row gap-2 mb-3">
  <form method="get" class="d-flex gap-2 flex-grow-1"><input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari produk"><button class="btn btn-navy">Cari</button></form>
  <a class="btn btn-mds" href="<?= site_url('admin/products/add') ?>">Tambah produk</a>
</div>
<div class="table-responsive card"><table class="table align-middle mb-0">
<thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th class="text-end">Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
  <td><img class="thumb" src="<?= e(upload_url('products', $r->image)) ?>" alt="" loading="lazy"></td>
  <td><?= e($r->name) ?><?= $r->is_featured ? ' <span class="badge text-bg-warning">Pilihan</span>' : '' ?></td>
  <td><?= e($r->category_name) ?></td>
  <td><?= ($r->price !== NULL) ? e(rupiah($r->price)) : '-' ?></td>
  <td class="text-end text-nowrap">
    <a class="btn btn-sm btn-navy" href="<?= site_url('admin/products/edit/'.$r->id) ?>">Edit</a>
    <?= form_open('admin/products/delete/'.$r->id, array('class' => 'd-inline', 'data-confirm' => 'Hapus produk ini?')) ?><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button><?= form_close() ?>
  </td>
</tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada produk.</td></tr><?php endif; ?>
</tbody></table></div>
