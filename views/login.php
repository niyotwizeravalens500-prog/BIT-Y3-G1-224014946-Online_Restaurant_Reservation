<?php $title = 'Log in'; ?>
<section class="narrow"><h1>Log in</h1>
<?php foreach ($err as $x): ?><p class="error-msg"><?= e($x) ?></p><?php endforeach; ?>
<form method="post" data-validate novalidate class="form">
  <?= csrf_field() ?>
  <label>Email<input type="email" name="email" required value="<?= e($email) ?>" autocomplete="email"></label>
  <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
  <button class="btn" type="submit">Log in</button>
  <p class="muted">New here? <a href="<?= url('register') ?>">Create an account</a></p>
</form></section>
