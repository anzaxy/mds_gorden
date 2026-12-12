<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Login Admin | MDS GORDEN</title>
<link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/admin.css') ?>" rel="stylesheet">
</head>
<body class="login-bg">
<div class="container d-flex align-items-center justify-content-center min-vh-100 py-4">
  <div class="login-box w-100">
    <h1 class="h3 text-center mb-1">MDS GORDEN</h1>
    <p class="text-center text-muted mb-4">Masuk ke admin dashboard</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?= form_open('admin/login') ?>
      <div class="mb-3"><label class="form-label" for="u">Username</label><input class="form-control form-control-lg" id="u" name="username" autocomplete="username" required autofocus></div>
      <div class="mb-3"><label class="form-label" for="p">Password</label><input class="form-control form-control-lg" id="p" type="password" name="password" autocomplete="current-password" required></div>
      <button class="btn btn-mds w-100" type="submit">Masuk</button>
    <?= form_close() ?>
    <a class="d-block text-center mt-3" href="<?= site_url() ?>">Kembali ke website</a>
  </div>
</div>
</body>
</html>
