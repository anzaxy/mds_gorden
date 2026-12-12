<section class="page-head">
  <div class="container">
    <nav class="crumb" aria-label="Breadcrumb">
      <a href="<?= site_url() ?>">Beranda</a><span class="sep">/</span><span>Layanan</span>
    </nav>
    <span class="eyebrow eyebrow-light">Layanan</span>
    <h1>Layanan Kami</h1>
    <p class="page-head-sub">Dari produksi kawat gorden hingga pengadaan mesin industri, kami siap mendukung kebutuhan usaha Anda.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="row row-cols-1 row-cols-md-2 g-3 g-lg-4">
      <?php
      $items = array(
        array('Produksi Kawat Gorden', 'Produksi kawat gorden untuk toko gorden, distributor, dan industri furniture.',
          '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="6.5" rx="7" ry="2.6"/><path d="M5 6.5v11c0 1.4 3.1 2.6 7 2.6s7-1.2 7-2.6v-11"/><path d="M5 12c0 1.4 3.1 2.6 7 2.6s7-1.2 7-2.6"/></svg>'),
        array('Aksesoris dan Komponen', 'Penyediaan aksesoris gorden serta komponen pendukungnya.',
          '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>'),
        array('Perlengkapan Industri', 'Baut, skrup, kawat paku, dan kawat duri untuk toko bangunan dan industri.',
          '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/></svg>'),
        array('Pengadaan Mesin Industri', 'Pengadaan mesin untuk kebutuhan industri dan produksi.',
          '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06A1.7 1.7 0 0 0 15 19.4a1.7 1.7 0 0 0-1 .6 1.7 1.7 0 0 0-.4 1.1V21a2 2 0 1 1-4 0v-.09A1.7 1.7 0 0 0 8.6 19.4a1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-.6-1 1.7 1.7 0 0 0-1.1-.4H3a2 2 0 1 1 0-4h.09A1.7 1.7 0 0 0 4.6 8.6a1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1-.6 1.7 1.7 0 0 0 .4-1.1V3a2 2 0 1 1 4 0v.09A1.7 1.7 0 0 0 15.4 4.6a1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.7 1.7 0 0 0 19.4 9c.1.37.32.71.6 1 .3.28.68.42 1.1.4H21a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.51.6Z"/></svg>')
      );
      foreach ($items as $i => $it): ?>
      <div class="col" data-reveal>
        <div class="svc-card">
          <span class="svc-num"><?= sprintf('%02d', $i + 1) ?></span>
          <span class="svc-icon"><?= $it[2] ?></span>
          <h3><?= e($it[0]) ?></h3>
          <p class="mb-0"><?= e($it[1]) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="section bg-soft">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-12 col-lg-5" data-reveal>
        <span class="eyebrow">Solusi</span>
        <h2 class="sec-title">Dukungan untuk usaha gorden dan industri</h2>
        <p class="about-para mt-3">Kami memahami kebutuhan toko gorden, distributor, toko bangunan, hingga industri furniture. Sampaikan kebutuhan Anda dan kami bantu mencarikan solusi yang sesuai.</p>
        <ul class="check-list">
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Produksi dan pengadaan langsung.</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Melayani pembelian rutin maupun partai besar.</li>
          <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Konsultasi cepat melalui WhatsApp.</li>
        </ul>
        <a class="btn btn-mds" href="<?= e(wa_link($cfg['whatsapp'], 'Halo '.$cfg['company_name'].', saya ingin bertanya tentang layanan.')) ?>" target="_blank" rel="noopener">Diskusikan Kebutuhan</a>
      </div>
      <div class="col-12 col-lg-7" data-reveal>
        <div class="about-media">
          <img class="main-img" src="<?= base_url('assets/img/workshop.jpg') ?>" alt="Kawat dan aksesoris gorden" loading="lazy" width="1200" height="900">
        </div>
      </div>
    </div>
  </div>
</section>
<section class="cta">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <span class="eyebrow eyebrow-light">Siap membantu</span>
        <h2>Butuh penawaran untuk kebutuhan usaha Anda?</h2>
        <p class="mb-0">Hubungi kami dan dapatkan informasi harga serta ketersediaan produk.</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a class="btn btn-mds btn-lg" href="<?= e(wa_link($cfg['whatsapp'], 'Halo '.$cfg['company_name'].', saya ingin meminta penawaran.')) ?>" target="_blank" rel="noopener">Hubungi via WhatsApp</a>
      </div>
    </div>
  </div>
</section>
