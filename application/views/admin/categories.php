<div class="card mb-3"><div class="card-body">
<?= form_open('admin/categories/save', array('class' => 'd-flex flex-column flex-sm-row gap-2')) ?>
  <input type="hidden" name="id" value="<?= $edit ? (int) $edit->id : 0 ?>">
  <input class="form-control form-control-lg" name="name" maxlength="100" required placeholder="Nama kategori" value="<?= e($edit ? $edit->name : '') ?>">
  <button class="btn btn-mds" type="submit"><?= $edit ? 'Simpan perubahan' : 'Tambah kategori' ?></button>
  <?php if ($edit): ?><a class="btn btn-outline-secondary" href="<?= site_url('admin/categories') ?>">Batal</a><?php endif; ?>
<?= form_close() ?>
</div></div>
<div class="table-responsive card"><table class="table align-middle mb-0">
<thead><tr><th>Kategori</th><th>Produk</th><th class="text-end">Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r->name) ?></td><td><?= (int) $r->total ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-navy" href="<?= site_url('admin/categories?edit='.$r->id) ?>">Edit</a>
<?= form_open('admin/categories/delete/'.$r->id, array('class' => 'd-inline', 'data-confirm' => 'Hapus kategori ini?')) ?><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button><?= form_close() ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
