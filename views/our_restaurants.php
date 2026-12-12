<?php $title = 'Our Restaurants'; ?>
<?php $restaurants = $restaurants ?? []; ?>
<section class="menu-heading our-restaurants-heading">
    <div>
        <p class="eyebrow">FIND YOUR TABLE</p>
        <h1>Our Restaurants</h1>
        <p>Choose from our welcoming locations across Kigali.</p>
    </div>
</section>

<div class="grid">
    <?php
$restaurantImages = [
  'restaurant-interior-1.jpg',
  'restaurant-interior-2.jpg',
  'restaurant-interior-3.jpg',
  'white-house.jpg'
];
foreach ($restaurants as $index => $r):
  $image = $restaurantImages[$index % count($restaurantImages)];
?>
    <article class="card restaurant-card">
        <img src="../assets/img/<?= e($image) ?>" alt="<?= e($r['name']) ?> dining">
        <div class="restaurant-card-info">
            <h3><?= e($r['name']) ?></h3>
            <p><?= e($r['location']) ?></p>
            <p class="muted"><?= e($r['phone']) ?></p>
            <a class="btn small" href="<?= url('reserve', ['restaurant_id' => $r['restaurant_id']]) ?>">Book here</a>
        </div>
    </article>
    <?php endforeach; ?>
    <?php if (!$restaurants): ?>
    <p class="empty">No restaurants are available right now.</p>
    <?php endif; ?>
</div>
