<?php $title = 'Tables'; ?>
<div class="bar"><h1>Tables at <?= e($r['name']) ?></h1><a class="btn" href="<?= url('table_form', ['restaurant_id' => $r['restaurant_id']]) ?>">Add table</a></div>
<div class="scroll"><table class="data"><thead><tr><th>Table</th><th>Seats</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $t): ?><tr>
  <td>#<?= (int)$t['table_number'] ?></td><td><?= (int)$t['capacity'] ?></td><td><span class="badge <?= e($t['status']) ?>"><?= e($t['status']) ?></span></td>
  <td class="actions"><a href="<?= url('table_form', ['id' => $t['table_id']]) ?>">Edit</a>
  <form method="post" action="<?= url('table_delete') ?>" class="inline" data-confirm="Delete this table and its reservations?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$t['table_id'] ?>"><button class="link danger">Delete</button></form></td>
</tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="4" class="empty">This restaurant has no tables. Add one so guests can book.</td></tr><?php endif; ?>
</tbody></table></div><p><a href="<?= url('restaurants') ?>">Back to restaurants</a></p>
