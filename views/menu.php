<?php $title = 'Menu'; ?>
<section class="menu-heading">
    <div>
        <p class="eyebrow">GOOD FOOD · GOOD MOOD</p>
        <h1>Our Menu</h1>
        <p>Discover our delicious dishes, made with fresh ingredients.</p>
    </div>
</section>
<div class="bar menu-searchbar">
    <h2>Explore our dishes</h2>
    <input id="search" type="search" placeholder="Search dishes or categories, e.g. Drinks" aria-label="Search the menu"
        value="<?= e($_GET['q'] ?? '') ?>">
</div>
<p id="sstatus" class="muted" role="status"></p>
<div class="menu-layout">
    <aside class="menu-sidebar" aria-label="Menu categories">
        <h2>Menu Categories</h2>
        <button type="button" class="category-filter active" data-category=""><span>All Items</span></button>
        <button type="button" class="category-filter" data-category="Starters"><span>Starters</span></button>
        <button type="button" class="category-filter" data-category="Mains"><span>Mains</span></button>
        <button type="button" class="category-filter" data-category="Desserts"><span>Desserts</span></button>
        <button type="button" class="category-filter" data-category="Drinks"><span>Drinks</span></button>
        <div class="sidebar-note"><strong>Fresh ingredients</strong><span>Every dish is prepared with care, just for
                you.</span></div>
    </aside>
    <div class="menu-results-wrap">
        <div id="results" class="grid menu-grid">
            <?php foreach ($items as $d): ?>
            <article class="card dish"><img src="../assets/img/<?= e($d['image']) ?>" alt="<?= e($d['name']) ?>"
                    width="400" height="260" loading="lazy">
                <div class="dish-info">
                    <h3><?= e($d['name']) ?></h3>
                    <p><?= e($d['description']) ?></p>
                    <div class="dish-meta"><span class="price"><?= number_format((int)$d['price']) ?> RWF</span><span
                            class="category-tag"><?= e($d['category']) ?></span></div>
                </div>
            </article>
            <?php endforeach; ?>
            <?php if (!$items): ?><p class="empty">No dishes match your search. Try another name or a category such as
                Mains.</p><?php endif; ?>
        </div>
    </div>
</div>