<?php $title = 'Create account'; ?>
<section class="narrow"><h1>Create your account</h1>
<?php foreach ($err as $x): ?><p class="error-msg"><?= e($x) ?></p><?php endforeach; ?>
<form method="post" data-validate novalidate class="form">
  <?= csrf_field() ?>
  <label>Username<input name="username" required pattern="[A-Za-z0-9_]{3,30}" title="3-30 letters, digits or underscores" value="<?= e($in['username']) ?>" autocomplete="username"></label>
  <label>Email<input type="email" name="email" required value="<?= e($in['email']) ?>" autocomplete="email"></label>
  <label>Password<input type="password" name="password" id="pw" required minlength="8" autocomplete="new-password"><small>8+ characters, with letters and digits.</small></label>
  <label>Confirm password<input type="password" name="password2" id="pw2" required autocomplete="new-password"></label>
  <button class="btn" type="submit">Create account</button>
  <p class="muted">Already registered? <a href="<?= url('login') ?>">Log in</a></p>
</form></section>
