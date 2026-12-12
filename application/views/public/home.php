<?php $hero_title = $cfg['tagline'] !== '' ? $cfg['tagline'] : $cfg['company_name']; ?>
<section class="hero">
  <div class="container">
    <div class="hero-inner" data-reveal>
      <span class="eyebrow eyebrow-light">Produsen &amp; Supplier Perlengkapan Gorden</span>
      <h1><?= e($hero_title) ?></h1>
      <p class="hero-sub"><?= e($cfg['description']) ?></p>
      <div class="hero-actions">
        <a class="btn btn-mds btn-lg" href="<?= site_url('produk') ?>">
          Lihat Produk
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a class="btn btn-outline-light btn-lg" href="<?= e(wa_link($cfg['whatsapp'], 'Halo '.$cfg['company_name'].', saya ingin bertanya.')) ?>" target="_blank" rel="noopener">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
          Pesan via WhatsApp
        </a>
      </div>
      <div class="hero-checks">
        <span><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Produksi sendiri</span>
        <span><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Harga dari produsen</span>
        <span><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Melayani partai besar</span>
      </div>
    </div>
  </div>
</section>

<section class="trust-wrap" aria-label="Keunggulan kami">
  <div class="container">
    <div class="trust-card" data-reveal>
      <div class="trust-item">
        <span class="trust-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg></span>
        <div><b>Kualitas Terjaga</b><small>Standar mutu di setiap produk yang kami sediakan.</small></div>
      </div>
      <div class="trust-item">
        <span class="trust-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.6 13.4 12 22l-9.4-9.4a2 2 0 0 1 0-2.8l7.2-7.2a2 2 0 0 1 1.4-.6H19a2 2 0 0 1 2 2v7.8a2 2 0 0 1-.4 1.6Z"/><circle cx="16.5" cy="7.5" r="1.4"/></svg></span>
        <div><b>Harga Kompetitif</b><small>Harga langsung dari produsen, tanpa perantara.</small></div>
      </div>
      <div class="trust-item">
        <span class="trust-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/></svg></span>
        <div><b>Pilihan Lengkap</b><small>Kawat, aksesoris, perlengkapan industri, dan mesin.</small></div>
      </div>
      <div class="trust-item">
        <span class="trust-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 18 0"/><path d="M3 12v4a2 2 0 0 0 2 2h1a1 1 0 0 0 1-1v-4a1 1 0 0 0-1-1H5"/><path d="M21 12v4a2 2 0 0 1-2 2h-1a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h1"/></svg></span>
        <div><b>Layanan Responsif</b><small>Konsultasi kebutuhan dengan mudah via WhatsApp.</small></div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="sec-head" data-reveal>
      <span class="eyebrow">Kategori</span>
      <div class="d-flex justify-content-between align-items-end gap-3 flex-wrap">
        <div>
          <h2 class="sec-title">Temukan Produk Sesuai Kebutuhan</h2>
          <p class="sec-sub">Dari kawat gorden, aksesoris, hingga perlengkapan industri, semuanya tersedia dalam satu tempat.</p>
        </div>
        <a class="link-arrow" href="<?= site_url('produk') ?>">Semua produk
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </div>
    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3">
      <?php foreach ($cat_counts as $i => $c): ?>
      <div class="col">
        <a class="cat-tile" href="<?= site_url('produk/kategori/'.$c->slug) ?>">
          <span class="cat-num"><?= sprintf('%02d', $i + 1) ?></span>
          <span class="cat-name"><?= e($c->name) ?></span>
          <span class="cat-foot">
            <span><?= (int) $c->total ?> produk</span>
            <span class="cat-arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
          </span>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section bg-soft">
  <div class="container">
    <div class="sec-head" data-reveal>
      <span class="eyebrow">Katalog</span>
      <div class="d-flex justify-content-between align-items-end gap-3 flex-wrap">
        <div>
          <h2 class="sec-title">Produk Pilihan</h2>
          <p class="sec-sub">Produk yang paling banyak dibutuhkan toko gorden, distributor, dan industri.</p>
        </div>
        <a class="link-arrow" href="<?= site_url('produk') ?>">Lihat semua
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </div>
    <?php if ($featured): ?>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
      <?php foreach ($featured as $p) { $this->load->view('public/_card', array('p' => $p, 'cfg' => $cfg)); } ?>
    </div>
    <?php else: ?>
    <p class="text-muted">Belum ada produk. Tambahkan melalui admin dashboard.</p>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-12 col-lg-6" data-reveal>
        <span class="eyebrow">Tentang Kami</span>
        <h2 class="sec-title">Mengenal <?= e($cfg['company_name']) ?></h2>
        <p class="about-para mt-3"><?= e(word_limiter($cfg['about_text'], 42)) ?></p>
        <ul class="check-list">
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Produksi kawat gorden dan penyediaan aksesoris.</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Melayani toko gorden, distributor, dan industri.</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Pengadaan perlengkapan industri dan mesin.</li>
        </ul>
        <a class="btn btn-navy" href="<?= site_url('tentang-kami') ?>">Selengkapnya</a>
      </div>
      <div class="col-12 col-lg-6" data-reveal>
        <div class="about-media">
          <img class="main-img" src="<?= base_url('assets/img/workshop.jpg') ?>" alt="Kawat dan aksesoris gorden <?= e($cfg['company_name']) ?>" loading="lazy" width="1200" height="900">
          <div class="about-chip">
            <span class="about-chip-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/></svg></span>
            <span><b>Produksi &amp; Pengadaan</b><small>Perlengkapan gorden dan industri</small></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section bg-soft">
  <div class="container">
    <div class="sec-head" data-reveal>
      <span class="eyebrow">Layanan</span>
      <div class="d-flex justify-content-between align-items-end gap-3 flex-wrap">
        <div>
          <h2 class="sec-title">Yang Kami Kerjakan</h2>
          <p class="sec-sub">Dukungan lengkap untuk kebutuhan usaha gorden, furniture, dan industri.</p>
        </div>
        <a class="link-arrow" href="<?= site_url('layanan') ?>">Lihat layanan
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
      <div class="col"><div class="svc-card"><span class="svc-num">01</span><span class="svc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="6.5" rx="7" ry="2.6"/><path d="M5 6.5v11c0 1.4 3.1 2.6 7 2.6s7-1.2 7-2.6v-11"/><path d="M5 12c0 1.4 3.1 2.6 7 2.6s7-1.2 7-2.6"/></svg></span><h3>Kawat Gorden</h3><p>Produksi kawat gorden untuk toko gorden, distributor, dan industri furniture.</p></div></div>
      <div class="col"><div class="svc-card"><span class="svc-num">02</span><span class="svc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg></span><h3>Aksesoris Gorden</h3><p>Penyediaan aksesoris gorden serta komponen pendukungnya.</p></div></div>
      <div class="col"><div class="svc-card"><span class="svc-num">03</span><span class="svc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/></svg></span><h3>Perlengkapan Industri</h3><p>Baut, skrup, kawat paku, dan kawat duri untuk toko bangunan dan industri.</p></div></div>
      <div class="col"><div class="svc-card"><span class="svc-num">04</span><span class="svc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06A1.7 1.7 0 0 0 15 19.4a1.7 1.7 0 0 0-1 .6 1.7 1.7 0 0 0-.4 1.1V21a2 2 0 1 1-4 0v-.09A1.7 1.7 0 0 0 8.6 19.4a1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-.6-1 1.7 1.7 0 0 0-1.1-.4H3a2 2 0 1 1 0-4h.09A1.7 1.7 0 0 0 4.6 8.6a1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1-.6 1.7 1.7 0 0 0 .4-1.1V3a2 2 0 1 1 4 0v.09A1.7 1.7 0 0 0 15.4 4.6a1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.7 1.7 0 0 0 19.4 9c.1.37.32.71.6 1 .3.28.68.42 1.1.4H21a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.51.6Z"/></svg></span><h3>Mesin Industri</h3><p>Pengadaan mesin untuk kebutuhan industri dan produksi.</p></div></div>
    </div>
  </div>
</section>

<section class="cta">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <span class="eyebrow eyebrow-light">Siap membantu</span>
        <h2>Butuh penawaran atau stok rutin?</h2>
        <p class="mb-0">Sampaikan kebutuhan Anda, tim kami akan membantu memberikan informasi harga dan ketersediaan produk.</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a class="btn btn-mds btn-lg" href="<?= e(wa_link($cfg['whatsapp'], 'Halo '.$cfg['company_name'].', saya ingin meminta penawaran.')) ?>" target="_blank" rel="noopener">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
          Hubungi via WhatsApp
        </a>
      </div>
    </div>
  </div>
</section>
