<?php $title = 'Home'; ?>
<section class="hero3"><div class="hero-in">
  <h1>Welcome to Restaurantly</h1>
  <p>Experience delicious food and wonderful moments.</p>
  <div class="cta-row"><a class="btn" href="<?= url('reserve') ?>">Book a Table</a><a class="btn ghost" href="<?= url('menu') ?>">Explore Our Menu</a></div>
</div>
<div class="mosaic">
  <img src="../assets/img/skewers.jpg" alt="Grilled beef skewers with peppers and onions" width="236" height="354">
  <img src="../assets/img/steak-burgers.jpg" alt="Sliced steak and burgers on a wooden board" width="236" height="354">
  <img src="../assets/img/vegetables.jpg" alt="Fresh tomatoes, carrots and peppers" width="236" height="353">
</div></section>
<section class="split">
  <div class="duo"><img src="../assets/img/brunch.jpg" alt="A table laid with brunch dishes and waffles" width="236" height="315"><img src="../assets/img/dinner-table.jpg" alt="Dinner table with pasta, salad and roast chicken" width="236" height="419"></div>
  <div><h2>About Restaurantly</h2>
    <p>Restaurantly brings friends and families together around honest, freshly cooked food. Pick a restaurant, choose your time, and your table is held for you.</p>
    <a class="btn small" href="<?= url('about') ?>">Read our story</a></div>
</section>
<section><h2>Popular dishes</h2>
  <div class="grid">
  <?php foreach ($dishes as $d): ?>
    <article class="card dish"><img src="../assets/img/<?= e($d['image']) ?>" alt="<?= e($d['name']) ?>" width="240" height="180">
      <h3><?= e($d['name']) ?></h3><p><?= e($d['description']) ?></p><p class="price"><?= number_format((int)$d['price']) ?> RWF</p></article>
  <?php endforeach; ?>
  </div>
</section>
