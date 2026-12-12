<?php $title = 'Reservations'; ?>
<div class="bar">
    <h1><?= is_staff() ? 'All reservations' : 'My reservations' ?></h1><a class="btn" href="<?= url('reserve') ?>">Book
        a table</a>
</div>
<div class="scroll">
    <table class="data">
        <thead>
            <tr>
                <th>When</th>
                <th>Restaurant</th>
                <th>Table</th>
                <th>Guest</th>
                <th>Party</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): $open = !in_array($r['status'], ['cancelled', 'completed'], true); ?><tr>
                <td><?= e(date('D j M Y, H:i', strtotime($r['reservation_time']))) ?></td>
                <td><?= e($r['restaurant']) ?></td>
                <td>#<?= (int)$r['table_number'] ?></td>
                <td><?= e($r['customer_name']) ?><br><span class="muted"><?= e($r['customer_phone']) ?></span></td>
                <td><?= (int)$r['party_size'] ?></td>
                <td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                <td class="actions">
                    <?php if ($open || is_staff()): ?><a
                        href="<?= url('reserve', ['id' => $r['reservation_id']]) ?>">Edit</a><?php endif; ?>
                    <?php if (is_staff()): ?>
                    <form method="post" action="<?= url('reservation_status') ?>" class="inline">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['reservation_id'] ?>">
                        <select name="status" aria-label="Status" data-status><?php foreach (RES_STATUSES as $s): ?>
                            <option <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select><button class="link">Set</button>
                    </form>
                    <form method="post" action="<?= url('reservation_delete') ?>" class="inline"
                        data-confirm="Delete this reservation permanently?"><?= csrf_field() ?><input type="hidden"
                            name="id" value="<?= (int)$r['reservation_id'] ?>"><button
                            class="link danger">Delete</button></form>
                    <?php elseif ($open): ?>
                    <form method="post" action="<?= url('reservation_status') ?>" class="inline"
                        data-confirm="Cancel this reservation?"><?= csrf_field() ?><input type="hidden" name="id"
                            value="<?= (int)$r['reservation_id'] ?>"><input type="hidden" name="status"
                            value="cancelled"><button class="link danger">Cancel</button></form>
                    <?php endif; ?>
                </td>
            </tr><?php endforeach; ?>
            <?php if (!$rows): ?><tr>
                <td colspan="7" class="empty">No reservations yet. Book your first table.</td>
            </tr><?php endif; ?>
        </tbody>
    </table>
</div>