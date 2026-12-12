<?php
  $cat_obj = isset($cat_obj) ? $cat_obj : NULL;
  $list_url = $cat_obj ? site_url('produk/kategori/'.$cat_obj->slug) : site_url('produk');
?>
<section class="page-head">
  <div class="container">
    <nav class="crumb" aria-label="Breadcrumb">
      <a href="<?= site_url() ?>">Beranda</a><span class="sep">/</span>
      <?php if ($cat_obj): ?>
      <a href="<?= site_url('produk') ?>">Produk</a><span class="sep">/</span><span><?= e($cat_obj->name) ?></span>
      <?php else: ?>
      <span>Produk</span>
      <?php endif; ?>
    </nav>
    <span class="eyebrow eyebrow-light"><?= $cat_obj ? 'Kategori Produk' : 'Katalog' ?></span>
    <h1><?= $cat_obj ? e($cat_obj->name) : 'Semua Produk' ?></h1>
    <p class="page-head-sub"><?= $cat_obj ? 'Pilihan '.e($cat_obj->name).' untuk kebutuhan toko gorden, distributor, dan industri.' : 'Kawat gorden, aksesoris, dan perlengkapan industri untuk kebutuhan usaha Anda.' ?></p>
  </div>
</section>
<section class="section">
  <div class="container">
    <form method="get" action="<?= $list_url ?>" class="filter-card mb-4">
      <div class="row g-2 align-items-center">
        <div class="col-12 col-lg-6">
          <div class="search-wrap">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari nama produk..." aria-label="Cari produk">
          </div>
        </div>
        <div class="col-12 col-lg-auto">
          <button class="btn btn-navy w-100" type="submit">Cari Produk</button>
        </div>
      </div>
      <div class="chips mt-3">
        <a class="chip <?= !$cat ? 'on' : '' ?>" href="<?= site_url('produk'.($q !== '' ? '?q='.urlencode($q) : '')) ?>">Semua</a>
        <?php foreach ($nav_cats as $c): ?>
        <a class="chip <?= $cat == $c->id ? 'on' : '' ?>" href="<?= site_url('produk/kategori/'.$c->slug.($q !== '' ? '?q='.urlencode($q) : '')) ?>"><?= e($c->name) ?></a>
        <?php endforeach; ?>
      </div>
    </form>

    <?php if ($products): ?>
    <p class="result-meta mb-3">Menampilkan <?= count($products) ?> dari <?= (int) $total ?> produk<?= $q !== '' ? ' untuk kata kunci &ldquo;'.e($q).'&rdquo;' : '' ?>.</p>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
      <?php foreach ($products as $p) { $this->load->view('public/_card', array('p' => $p, 'cfg' => $cfg)); } ?>
    </div>
    <nav class="mt-4" aria-label="Halaman"><?= $pagination ?></nav>
    <?php else: ?>
    <div class="empty-state" data-reveal>
      <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <h3><?= $cat_obj ? 'Belum ada produk di kategori ini' : 'Produk tidak ditemukan' ?></h3>
      <p class="mb-3">Coba kata kunci atau kategori lain, atau lihat seluruh katalog kami.</p>
      <a class="btn btn-navy" href="<?= site_url('produk') ?>">Lihat Semua Produk</a>
    </div>
    <?php endif; ?>
  </div>
</section>
