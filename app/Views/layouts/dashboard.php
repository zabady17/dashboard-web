<!doctype html>
<html lang="en" data-bs-theme="auto">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Dashboard') ?></title>

  <script src="<?= base_url('assets/js/color-modes.js') ?>"></script>
  <link href="<?= base_url('bootstrap-5.3.8-dist/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/dashboard.css') ?>" rel="stylesheet">
  <?= $this->renderSection('styles') ?>
</head>
<body>

  <!-- navbar (the "Company name" top bar) -->
  <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow" data-bs-theme="dark">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="<?= site_url('dashboard') ?>">
      <?= esc(env('app.name', 'Naufal Fairuzzabadi::260635006')) ?>
    </a>
    <!-- ...rest of the example's header (toggler, search, sign out)... -->
  </header>

  <div class="container-fluid">
    <div class="row">

      <!-- sidebar: ideally move this into its own partial -->
      <?= $this->include('layouts/_sidebar') ?>

      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <?= $this->renderSection('content') ?>
      </main>

    </div>
  </div>

  <script src="<?= base_url('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') ?>"></script>
  <?= $this->renderSection('scripts') ?>
</body>
</html>