<?php $uri = service('uri')->getSegment(1); ?>

<div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
  <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">

    <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">

      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 <?= $uri === 'dashboard' ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 <?= $uri === 'orders' ? 'active' : '' ?>" href="<?= site_url('orders') ?>">Orders</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 <?= $uri === 'products' ? 'active' : '' ?>" href="<?= site_url('products') ?>">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 <?= $uri === 'tablemahasiswa' ? 'active' : '' ?>" href="<?= site_url('mahasiswa') ?>">Table Mahasiswa</a>
        </li>
      </ul>

      <hr class="my-3">

      <ul class="nav flex-column mb-auto">
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 <?= $uri === 'settings' ? 'active' : '' ?>" href="<?= site_url('settings') ?>">Settings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 <?= $uri === 'signin' ? 'active' : '' ?>" href="<?= site_url('signin') ?>">Sign in</a>
        </li>
        <li class="nav-item">
            <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="nav-link d-flex align-items-center gap-2">Sign out</button>
            </form>
        </li>
      </ul>

    </div>
  </div>
</div>