<?php $title = 'Manage restaurants'; ?>
<div class="bar">
    <h1>Restaurants</h1><a class="btn" href="<?= url('restaurant_form') ?>">Add restaurant</a>
</div>
<div class="scroll">
    <table class="data">
        <thead>
            <tr>
                <th>Name</th>
                <th>Location</th>
                <th>Phone</th>
                <th>Tables</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?><tr>
                <td><?= e($r['name']) ?></td>
                <td><?= e($r['location']) ?></td>
                <td><?= e($r['phone']) ?></td>
                <td><?= (int)$r['table_count'] ?></td>
                <td class="actions"><a href="<?= url('tables', ['restaurant_id' => $r['restaurant_id']]) ?>">Tables</a>
                    <a href="<?= url('restaurant_form', ['id' => $r['restaurant_id']]) ?>">Edit</a>
                    <form method="post" action="<?= url('restaurant_delete') ?>" class="inline"
                        data-confirm="Delete this restaurant and all its tables and reservations?">
                        <?= csrf_field() ?><input type="hidden" name="id"
                            value="<?= (int)$r['restaurant_id'] ?>"><button class="link danger">Delete</button></form>
                </td>
            </tr><?php endforeach; ?>
            <?php if (!$rows): ?><tr>
                <td colspan="5" class="empty">No restaurants yet. Add the first one.</td>
            </tr><?php endif; ?>
        </tbody>
    </table>
</div>