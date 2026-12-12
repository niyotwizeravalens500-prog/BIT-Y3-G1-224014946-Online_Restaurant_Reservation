<?php $title = 'Manage menu items'; ?>
<div class="bar"><h1>Menu items</h1><a class="btn" href="<?= url('menu_item_form') ?>">Add menu item</a></div>
<div class="scroll"><table class="data"><thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Availability</th><th>Featured</th><th>Image</th><th></th></tr></thead><tbody>
<?php foreach ($items as $item): ?><tr>
  <td><?= e($item['name']) ?></td><td><?= e($item['category']) ?></td><td><?= number_format((int)$item['price']) ?> RWF</td>
  <td><span class="badge <?= (int)$item['available'] ? 'available' : 'unavailable' ?>"><?= (int)$item['available'] ? 'Available' : 'Hidden' ?></span></td>
  <td><?= (int)$item['popular'] ? 'Yes' : 'No' ?></td><td><img class="menu-item-thumb" src="../assets/img/<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>"></td>
  <td class="actions"><a href="<?= url('menu_item_form', ['id' => $item['item_id']]) ?>">Edit</a>
    <form method="post" action="<?= url('menu_item_delete') ?>" class="inline" data-confirm="Delete this menu item?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$item['item_id'] ?>"><button class="link danger" type="submit">Delete</button></form></td>
</tr><?php endforeach; ?>
<?php if (!$items): ?><tr><td colspan="7" class="empty">No menu items yet. Add the first item.</td></tr><?php endif; ?>
</tbody></table></div>
