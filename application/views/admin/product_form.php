<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<?php if (validation_errors()): ?><div class="alert alert-danger"><?= validation_errors('<div>', '</div>') ?></div><?php endif; ?>
<div class="card"><div class="card-body">
<?= form_open_multipart($p ? 'admin/products/edit/'.$p->id : 'admin/products/add') ?>
  <div class="mb-3"><label class="form-label" for="name">Nama produk</label><input class="form-control form-control-lg" id="name" name="name" maxlength="150" required value="<?= set_value('name', $p ? $p->name : '') ?>"></div>
  <div class="mb-3"><label class="form-label" for="cat">Kategori</label>
    <select class="form-select form-select-lg" id="cat" name="category_id" required>
      <option value="">Pilih kategori</option>
      <?php foreach ($cats as $c): ?><option value="<?= (int) $c->id ?>" <?= set_select('category_id', $c->id, $p && $p->category_id == $c->id) ?>><?= e($c->name) ?></option><?php endforeach; ?>
    </select></div>
  <div class="mb-3"><label class="form-label" for="price">Harga (Rp, boleh dikosongkan)</label><input class="form-control form-control-lg" id="price" name="price" inputmode="numeric" value="<?= set_value('price', $p ? $p->price : '') ?>"></div>
  <div class="mb-3"><label class="form-label" for="desc">Deskripsi</label><textarea class="form-control" id="desc" name="description" rows="5" maxlength="3000"><?= set_value('description', $p ? $p->description : '') ?></textarea></div>
  <div class="mb-3"><label class="form-label" for="image">Foto produk (JPG/PNG/WEBP, maks. 3 MB)</label>
    <input class="form-control" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-preview="prev">
    <img id="prev" class="preview mt-2 <?= ($p && $p->image) ? '' : 'd-none' ?>" src="<?= $p ? e(upload_url('products', $p->image)) : '' ?>" alt="Pratinjau"></div>
  <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="feat" name="is_featured" value="1" <?= set_checkbox('is_featured', '1', $p && $p->is_featured) ?>><label class="form-check-label" for="feat">Tampilkan di Produk Pilihan (Beranda)</label></div>
  <div class="d-grid d-sm-flex gap-2"><button class="btn btn-mds" type="submit">Simpan</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/products') ?>">Batal</a></div>
<?= form_close() ?>
</div></div>
