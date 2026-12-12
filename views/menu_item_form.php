<?php $title = $id ? 'Edit menu item' : 'Add menu item'; ?>
<section class="narrow">
    <h1><?= e($title) ?></h1>
    <?php foreach ($err as $x): ?><p class="error-msg"><?= e($x) ?></p><?php endforeach; ?>
    <form method="post" data-validate novalidate class="form"><?= csrf_field() ?>
        <label>Name<input name="name" required minlength="2" maxlength="80" value="<?= e($row['name']) ?>"></label>
        <label>Description<textarea name="description" required minlength="2"
                maxlength="200"><?= e($row['description']) ?></textarea></label>
        <label>Price (RWF)<input type="number" name="price" required min="0" max="2147483647" step="1"
                value="<?= e($row['price']) ?>"></label>
        <label>Menu category<select name="category" required>
                <?php foreach (MENU_CATEGORIES as $category): ?><option value="<?= e($category) ?>"
                    <?= $row['category'] === $category ? 'selected' : '' ?>><?= e($category) ?></option>
                <?php endforeach; ?>
            </select></label>
        <label>Photo<select name="image" id="menu_image" required>
                <?php foreach ($images as $image): ?><option value="<?= e($image) ?>"
                    <?= $row['image'] === $image ? 'selected' : '' ?>><?= e($image) ?></option><?php endforeach; ?>
            </select><img class="menu-photo-preview" id="menu-image-preview" src="../assets/img/<?= e($row['image']) ?>"
                alt="Selected menu photo preview"></label>
        <label class="check-label"><input type="checkbox" name="popular" value="1"
                <?= (int)$row['popular'] ? 'checked' : '' ?>> Feature this item on the home page</label>
        <label class="check-label"><input type="checkbox" name="available" value="1"
                <?= (int)$row['available'] ? 'checked' : '' ?>> Show this item on the public menu</label>
        <button class="btn" type="submit"><?= $id ? 'Save changes' : 'Add menu item' ?></button> <a
            href="<?= url('menu_items') ?>">Cancel</a>
    </form>
</section>