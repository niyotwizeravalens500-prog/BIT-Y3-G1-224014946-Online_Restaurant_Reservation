<?php $title = $id ? 'Edit user' : 'Add user'; ?>
<section class="narrow">
    <h1><?= e($title) ?></h1>
    <?php foreach ($err as $x): ?><p class="error-msg"><?= e($x) ?></p><?php endforeach; ?>
    <form method="post" data-validate novalidate class="form"><?= csrf_field() ?>
        <label>Username<input name="username" required pattern="[A-Za-z0-9_]{3,30}"
                value="<?= e($row['username']) ?>"></label>
        <label>Email<input type="email" name="email" required value="<?= e($row['email']) ?>"></label>
        <label>Role<select name="role"><?php foreach (['customer', 'staff'] as $s): ?><option
                    <?= $row['role'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></label>
        <?php if (!$id): ?><label>Password<input type="password" name="password" required minlength="8"
                autocomplete="new-password"></label><?php endif; ?>
        <button class="btn" type="submit">Save user</button> <a href="<?= url('users') ?>">Cancel</a>
    </form>
</section>