<?php $seg = $this->uri->segment(2); ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> | Admin MDS GORDEN</title>
<link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/admin.css') ?>" rel="stylesheet">
</head>
<body class="admin">
<nav class="navbar navbar-dark admin-top d-lg-none sticky-top">
  <div class="container-fluid">
    <span class="navbar-brand mb-0">MDS GORDEN Admin</span>
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#side" aria-controls="side" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
  </div>
</nav>
<div class="d-lg-flex">
  <aside class="offcanvas-lg offcanvas-start admin-side" tabindex="-1" id="side">
    <div class="offcanvas-header d-lg-none"><span class="text-white fw-bold">Menu</span><button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#side" aria-label="Tutup"></button></div>
    <div class="offcanvas-body flex-column p-3">
      <div class="side-brand d-none d-lg-block mb-3">MDS GORDEN</div>
      <a class="<?= $seg == 'dashboard' || $seg == '' ? 'on' : '' ?>" href="<?= site_url('admin') ?>">Dashboard</a>
      <a class="<?= $seg == 'products' ? 'on' : '' ?>" href="<?= site_url('admin/products') ?>">Produk</a>
      <a class="<?= $seg == 'categories' ? 'on' : '' ?>" href="<?= site_url('admin/categories') ?>">Kategori</a>
      <a class="<?= $seg == 'gallery' ? 'on' : '' ?>" href="<?= site_url('admin/gallery') ?>">Galeri</a>
      <a class="<?= $seg == 'messages' ? 'on' : '' ?>" href="<?= site_url('admin/messages') ?>">Pesan<?= $unread ? ' <span class="badge text-bg-warning">'.(int) $unread.'</span>' : '' ?></a>
      <a class="<?= $seg == 'settings' ? 'on' : '' ?>" href="<?= site_url('admin/settings') ?>">Info Perusahaan</a>
      <a href="<?= site_url() ?>" target="_blank" rel="noopener">Lihat Website</a>
      <?= form_open('admin/logout', array('class' => 'mt-3')) ?><button class="btn btn-outline-light w-100" type="submit">Keluar (<?= e($admin_name) ?>)</button><?= form_close() ?>
    </div>
  </aside>
  <main class="flex-grow-1 p-3 p-lg-4 admin-main">
    <h1 class="h3 mb-3"><?= e($title) ?></h1>
    <?php if ($this->session->flashdata('ok')): ?><div class="alert alert-success"><?= e($this->session->flashdata('ok')) ?></div><?php endif; ?>
    <?php if ($this->session->flashdata('bad')): ?><div class="alert alert-danger"><?= e($this->session->flashdata('bad')) ?></div><?php endif; ?>
