<?php
$title = ($id ?? 0) ? 'Edit table' : 'Add table';
$tableNumber = $row['table_number'] ?? '';
$capacity = $row['capacity'] ?? 2;
$status = $row['status'] ?? 'available';
?>
<section class="narrow">
    <h1><?= e($title) ?> &middot; <?= e($r['name'] ?? '') ?></h1>
    <?php foreach ($err as $x): ?><p class="error-msg"><?= e($x) ?></p><?php endforeach; ?>
    <form method="post" data-validate novalidate class="form"><?= csrf_field() ?>
        <label>Table number<input type="number" name="table_number" required min="1" max="999"
                value="<?= e($tableNumber) ?>"></label>
        <label>Seats<input type="number" name="capacity" required min="1" max="20" value="<?= e($capacity) ?>"></label>
        <label>Status<select name="status"><?php foreach (['available', 'unavailable'] as $s): ?><option
                    value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?></select></label>
        <button class="btn" type="submit">Save table</button> <a
            href="<?= url('tables', ['restaurant_id' => (int)($r['restaurant_id'] ?? 0)]) ?>">Cancel</a>
    </form>
</section>