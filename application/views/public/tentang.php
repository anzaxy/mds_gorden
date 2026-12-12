<section class="page-head">
  <div class="container">
    <nav class="crumb" aria-label="Breadcrumb">
      <a href="<?= site_url() ?>">Beranda</a><span class="sep">/</span><span>Tentang Kami</span>
    </nav>
    <span class="eyebrow eyebrow-light">Profil Perusahaan</span>
    <h1>Tentang Kami</h1>
    <p class="page-head-sub">Mengenal lebih dekat <?= e($cfg['company_name']) ?>.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-12 col-lg-6" data-reveal>
        <span class="eyebrow">Tentang <?= e($cfg['company_name']) ?></span>
        <h2 class="sec-title">Mengutamakan kualitas dan pelayanan</h2>
        <div class="mt-3">
          <?php foreach (preg_split('/\n\s*\n/', trim($cfg['about_text'])) as $para): ?>
          <p class="about-para"><?= nl2br(e($para)) ?></p>
          <?php endforeach; ?>
        </div>
        <div class="quote-band"><?= e($cfg['tagline']) ?></div>
        <a class="btn btn-mds" href="<?= site_url('kontak-kami') ?>">Hubungi Kami</a>
      </div>
      <div class="col-12 col-lg-6" data-reveal>
        <div class="about-media">
          <img class="main-img" src="<?= base_url('assets/img/workshop.jpg') ?>" alt="Perlengkapan gorden dan industri <?= e($cfg['company_name']) ?>" loading="lazy" width="1200" height="900">
          <div class="about-chip">
            <span class="about-chip-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/></svg></span>
            <span><b>Produksi &amp; Pengadaan</b><small>Perlengkapan gorden dan industri</small></span>
          </div>
        </div>
      </div>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-3 mt-2 mt-lg-4">
      <div class="col" data-reveal>
        <div class="value-card">
          <span class="svc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg></span>
          <h3>Kualitas</h3>
          <p>Standar mutu dijaga di setiap produk yang kami produksi dan sediakan.</p>
        </div>
      </div>
      <div class="col" data-reveal>
        <div class="value-card">
          <span class="svc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 18 0"/><path d="M3 12v4a2 2 0 0 0 2 2h1a1 1 0 0 0 1-1v-4a1 1 0 0 0-1-1H5"/><path d="M21 12v4a2 2 0 0 1-2 2h-1a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h1"/></svg></span>
          <h3>Pelayanan</h3>
          <p>Respons cepat dan komunikasi yang jelas untuk setiap kebutuhan pelanggan.</p>
        </div>
      </div>
      <div class="col" data-reveal>
        <div class="value-card">
          <span class="svc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1L12 21l7.7-7.6 1.1-1a5.5 5.5 0 0 0 0-7.8Z"/></svg></span>
          <h3>Kepercayaan</h3>
          <p>Menjadi mitra jangka panjang bagi toko, distributor, dan industri.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="cta">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <span class="eyebrow eyebrow-light">Mari bekerja sama</span>
        <h2>Siap menjadi mitra kebutuhan gorden dan industri Anda?</h2>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a class="btn btn-mds btn-lg" href="<?= e(wa_link($cfg['whatsapp'], 'Halo '.$cfg['company_name'].', saya ingin bertanya.')) ?>" target="_blank" rel="noopener">Hubungi via WhatsApp</a>
      </div>
    </div>
  </div>
</section>
