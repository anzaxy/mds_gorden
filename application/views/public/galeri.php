<section class="page-head">
  <div class="container">
    <nav class="crumb" aria-label="Breadcrumb">
      <a href="<?= site_url() ?>">Beranda</a><span class="sep">/</span><span>Galeri</span>
    </nav>
    <span class="eyebrow eyebrow-light">Galeri</span>
    <h1>Galeri Kami</h1>
    <p class="page-head-sub">Dokumentasi produk dan aktivitas <?= e($cfg['company_name']) ?>.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <?php if ($photos): ?>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
      <?php foreach ($photos as $g): ?>
      <div class="col">
        <button class="gitem" type="button" data-gallery data-img="<?= e(upload_url('gallery', $g->image)) ?>" data-title="<?= e($g->title) ?>" aria-label="Perbesar foto <?= e($g->title ?: $cfg['company_name']) ?>">
          <span class="gimg">
            <img src="<?= e(upload_url('gallery', $g->image)) ?>" alt="<?= e($g->title) ?>" loading="lazy" width="600" height="600">
            <span class="glight" aria-hidden="true"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span>
            <?php if ($g->title): ?><span class="gcap"><?= e($g->title) ?></span><?php endif; ?>
          </span>
        </button>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state" data-reveal>
      <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
      <h3>Belum ada foto di galeri</h3>
      <p class="mb-3">Foto produk dan aktivitas akan tampil di sini.</p>
      <a class="btn btn-navy" href="<?= site_url('produk') ?>">Lihat Produk</a>
    </div>
    <?php endif; ?>
  </div>
</section>

<div class="modal fade" id="lightbox" tabindex="-1" aria-labelledby="lightboxTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Tutup" style="z-index:2"></button>
      <img class="lightbox-img" id="lightboxImg" src="" alt="">
      <div class="lightbox-cap" id="lightboxTitle"></div>
    </div>
  </div>
</div>
