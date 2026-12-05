<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
  <form action="<?= site_url('signin') ?>" method="post">
    <?= csrf_field() ?>

    <h1 class="h3 mb-3 fw-normal">Please sign in</h1>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger py-2 small">
        <?= esc(session()->getFlashdata('error')) ?>
      </div>
    <?php endif ?>

    <div class="form-floating">
      <input type="email" name="email" class="form-control" id="floatingInput"
             placeholder="name@example.com" value="<?= esc(old('email')) ?>" required>
      <label for="floatingInput">Email address</label>
    </div>
    <div class="form-floating">
      <input type="password" name="password" class="form-control" id="floatingPassword"
             placeholder="Password" required>
      <label for="floatingPassword">Password</label>
    </div>

    <div class="form-check text-start my-3">
      <input class="form-check-input" type="checkbox" name="remember" value="1" id="checkDefault">
      <label class="form-check-label" for="checkDefault">Remember me</label>
    </div>

    <button class="btn btn-primary w-100 py-2" type="submit">Sign in</button>
    <p class="mt-5 mb-3 text-body-secondary">&copy; <?= date('Y') ?> <?= 'Naufal Fairuzzabadi::260635006'?></p>
  </form>
<?= $this->endSection() ?>