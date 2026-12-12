<?php
  $msg = 'Halo '.$cfg['company_name'].', saya ingin memesan: '.$p->name;
  $has_price = ($p->price !== NULL && $p->price !== '');
?>
<section class="section pt-4">
  <div class="container">
    <nav class="crumb mb-4" aria-label="Breadcrumb">
      <a href="<?= site_url('produk') ?>">Produk</a><span class="sep">/</span>
      <a href="<?= site_url('produk/kategori/'.$p->category_slug) ?>"><?= e($p->category_name) ?></a><span class="sep">/</span>
      <span><?= e($p->name) ?></span>
    </nav>
    <div class="row g-4 g-lg-5">
      <div class="col-12 col-lg-6" data-reveal>
        <div class="detail-media">
          <img src="<?= e(upload_url('products', $p->image)) ?>" alt="<?= e($p->name) ?>" width="800" height="800">
          <span class="pbadge"><?= e($p->category_name) ?></span>
        </div>
      </div>
      <div class="col-12 col-lg-6" data-reveal>
        <span class="category-pill"><?= e($p->category_name) ?></span>
        <h1 class="detail-title"><?= e($p->name) ?></h1>
        <div class="price-box">
          <div class="label">Harga</div>
          <div class="value <?= $has_price ? '' : 'small' ?>"><?= $has_price ? e(rupiah($p->price)) : 'Minta Penawaran' ?></div>
          <?php if (!$has_price): ?><div class="small text-muted">Hubungi kami untuk informasi harga dan ketersediaan.</div><?php endif; ?>
        </div>
        <p class="detail-desc"><?= nl2br(e($p->description)) ?></p>
        <div class="d-grid d-sm-flex gap-2 mt-3">
          <a class="btn btn-wa btn-lg" href="<?= e(wa_link($cfg['whatsapp'], $msg)) ?>" target="_blank" rel="noopener">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
            Pesan via WhatsApp
          </a>
          <a class="btn btn-outline-navy btn-lg" href="<?= site_url('kontak-kami') ?>">Ajukan Pertanyaan</a>
        </div>
        <ul class="check-list mt-4 mb-0">
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Konsultasikan ketersediaan stok dan harga via WhatsApp.</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Melayani kebutuhan toko, distributor, dan industri.</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Tim kami siap membantu proses pemesanan Anda.</li>
        </ul>
      </div>
    </div>
    <?php if ($related): ?>
    <div class="sec-head mt-5 mb-3">
      <span class="eyebrow">Katalog</span>
      <h2 class="sec-title">Produk Terkait</h2>
    </div>
    <div class="row row-cols-2 row-cols-md-4 g-3">
      <?php foreach ($related as $r) { $this->load->view('public/_card', array('p' => $r, 'cfg' => $cfg)); } ?>
    </div>
    <?php endif; ?>
  </div>
</section>
