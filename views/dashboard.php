<?php $title = 'Staff dashboard'; ?>
<h1>Staff dashboard</h1>
<div class="stats">
  <div class="stat"><b><?= (int)$s['customers'] ?></b>Total customers</div>
  <div class="stat"><b><?= (int)$s['restaurants'] ?></b>Total restaurants</div>
  <div class="stat"><b><?= (int)$s['tables_total'] ?></b>Total tables</div>
  <div class="stat"><b><?= (int)$s['reservations'] ?></b>Total reservations</div>
</div>
<h2>Management</h2>
<div class="grid">
  <article class="card"><h3>Users</h3><p class="muted">View, add, edit and delete accounts.</p><a class="btn small" href="<?= url('users') ?>">View</a> <a class="btn small" href="<?= url('user_form') ?>">Add</a></article>
  <article class="card"><h3>Menu items</h3><p class="muted">Add, edit and delete dishes in the menu categories.</p><a class="btn small" href="<?= url('menu_items') ?>">Manage</a> <a class="btn small" href="<?= url('menu_item_form') ?>">Add</a></article>
  <article class="card"><h3>Restaurants</h3><p class="muted">View, add, edit and delete restaurants.</p><a class="btn small" href="<?= url('restaurants') ?>">View</a> <a class="btn small" href="<?= url('restaurant_form') ?>">Add</a></article>
  <article class="card"><h3>Tables</h3><p class="muted">Open a restaurant to manage its tables.</p><a class="btn small" href="<?= url('restaurants') ?>">View</a></article>
  <article class="card"><h3>Reservations</h3><p class="muted">View, add, edit and delete bookings.</p><a class="btn small" href="<?= url('reservations') ?>">View</a> <a class="btn small" href="<?= url('reserve') ?>">Add</a></article>
</div>
<h2>Reports</h2>
<div class="grid reports">
  <div class="scroll"><table class="data"><caption>Bookings per restaurant</caption><thead><tr><th>Restaurant</th><th>Bookings</th><th>Guests</th></tr></thead><tbody>
    <?php foreach ($byRest as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= (int)$r['bookings'] ?></td><td><?= (int)$r['guests'] ?></td></tr><?php endforeach; ?></tbody></table></div>
  <div class="scroll"><table class="data"><caption>Tables booked more than once</caption><thead><tr><th>Restaurant</th><th>Table</th><th>Bookings</th></tr></thead><tbody>
    <?php foreach ($busy as $r): ?><tr><td><?= e($r['restaurant']) ?></td><td>#<?= (int)$r['table_number'] ?></td><td><?= (int)$r['bookings'] ?></td></tr><?php endforeach; ?>
    <?php if (!$busy): ?><tr><td colspan="3" class="empty">No table has been booked twice yet.</td></tr><?php endif; ?></tbody></table></div>
  <div class="scroll"><table class="data"><caption>Guests who book more than average</caption><thead><tr><th>Guest</th><th>Bookings</th></tr></thead><tbody>
    <?php foreach ($repeat as $r): ?><tr><td><?= e($r['customer_name']) ?></td><td><?= (int)$r['bookings'] ?></td></tr><?php endforeach; ?>
    <?php if (!$repeat): ?><tr><td colspan="2" class="empty">Not enough bookings yet.</td></tr><?php endif; ?></tbody></table></div>
</div>
