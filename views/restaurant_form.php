<?php $title = $id ? 'Edit restaurant' : 'Add restaurant'; ?>
<section class="narrow"><h1><?= e($title) ?></h1>
<?php foreach ($err as $x): ?><p class="error-msg"><?= e($x) ?></p><?php endforeach; ?>
<form method="post" data-validate novalidate class="form"><?= csrf_field() ?>
  <label>Name<input name="name" required minlength="2" maxlength="100" value="<?= e($row['name']) ?>"></label>
  <label>Location<input name="location" required minlength="3" maxlength="150" value="<?= e($row['location']) ?>"></label>
  <label>Phone<input name="phone" required pattern="\+?[0-9 ]{9,15}" title="9-15 digits, optional leading +" value="<?= e($row['phone']) ?>"></label>
  <button class="btn" type="submit">Save restaurant</button> <a href="<?= url('restaurants') ?>">Cancel</a>
</form></section>
