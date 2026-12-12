<?php $seg = $this->uri->segment(1); ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(($title ? $title.' | ' : '').$cfg['company_name']) ?></title>
<meta name="description" content="<?= e($cfg['description']) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e(($title ? $title.' | ' : '').$cfg['company_name']) ?>">
<meta property="og:description" content="<?= e($cfg['description']) ?>">
<meta property="og:image" content="<?= base_url('assets/img/hero-wire.jpg') ?>">
<meta name="theme-color" content="#0B1F3A">
<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/favicon.svg') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
<script>
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.documentElement.classList.add('reveal-ready');
  }
</script>
</head>
<body>
<div class="topbar d-none d-lg-block">
  <div class="container d-flex align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-4">
      <span class="titem">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
        <span class="top-addr text-truncate"><?= e($cfg['address']) ?></span>
      </span>
      <?php if ($cfg['work_hours'] !== ''): ?>
      <span class="titem">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        <?= e($cfg['work_hours']) ?>
      </span>
      <?php endif; ?>
    </div>
    <div class="d-flex align-items-center gap-4">
      <?php if ($cfg['email'] !== ''): ?>
      <a class="titem" href="mailto:<?= e($cfg['email']) ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
        <?= e($cfg['email']) ?>
      </a>
      <?php endif; ?>
      <a class="titem" href="<?= e(wa_link($cfg['whatsapp'])) ?>" target="_blank" rel="noopener">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <?= e($cfg['whatsapp']) ?>
      </a>
    </div>
  </div>
</div>
<header class="site-nav sticky-top" id="siteNav">
  <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Navigasi utama">
    <div class="container">
      <a class="navbar-brand brand m-0 p-0" href="<?= site_url() ?>">
        <span class="brand-mark" aria-hidden="true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="6.5" rx="7" ry="2.6"/><path d="M5 6.5v11c0 1.4 3.1 2.6 7 2.6s7-1.2 7-2.6v-11"/><path d="M5 12c0 1.4 3.1 2.6 7 2.6s7-1.2 7-2.6"/></svg>
        </span>
        <span>
          <span class="brand-name"><?= e($cfg['company_name']) ?></span>
          <span class="brand-sub">Perlengkapan Gorden &amp; Industri</span>
        </span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link <?= $seg == '' ? 'active' : '' ?>" href="<?= site_url() ?>">Beranda</a></li>
          <li class="nav-item"><a class="nav-link <?= $seg == 'tentang-kami' ? 'active' : '' ?>" href="<?= site_url('tentang-kami') ?>">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link <?= $seg == 'produk' ? 'active' : '' ?>" href="<?= site_url('produk') ?>">Produk</a></li>
          <li class="nav-item"><a class="nav-link <?= $seg == 'layanan' ? 'active' : '' ?>" href="<?= site_url('layanan') ?>">Layanan</a></li>
          <li class="nav-item"><a class="nav-link <?= $seg == 'galeri' ? 'active' : '' ?>" href="<?= site_url('galeri') ?>">Galeri</a></li>
          <li class="nav-item"><a class="nav-link <?= $seg == 'kontak-kami' ? 'active' : '' ?>" href="<?= site_url('kontak-kami') ?>">Kontak Kami</a></li>
          <li class="nav-item d-lg-none w-100"><a class="btn btn-mds w-100 mt-3" href="<?= site_url('kontak-kami') ?>">Hubungi Kami</a></li>
        </ul>
        <a class="btn btn-mds btn-sm nav-cta d-none d-lg-inline-flex" href="<?= site_url('kontak-kami') ?>">
          Hubungi Kami
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </div>
  </nav>
</header>
<main>
