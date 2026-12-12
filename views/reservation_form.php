<?php $title = $id ? 'Edit reservation' : 'Reservations'; ?>
<section class="narrow">
    <h1><?= $id ? 'Edit reservation' : 'Book a table' ?></h1>
    <?php foreach ($err as $x): ?><p class="error-msg"><?= e($x) ?></p><?php endforeach; ?>
    <p class="muted">Your restaurant, date, time and guest-count selection can be saved in this browser while you complete the form. Your name and phone number are never saved in browser storage.</p>
    <form method="post" data-validate novalidate class="form" id="resform" data-ignore="<?= (int)$id ?>">
        <?= csrf_field() ?>
        <label>Customer name<input name="customer_name" required minlength="2" maxlength="80"
                value="<?= e($row['customer_name']) ?>"></label>
        <label>Phone number<input name="customer_phone" required pattern="\+?[0-9 ]{9,15}"
                title="9-15 digits, optional leading +" value="<?= e($row['customer_phone']) ?>"></label>
        <label>Restaurant<select name="restaurant_id" id="restaurant_id" required>
                <option value="">Choose a restaurant</option>
                <?php foreach ($restaurants as $r): ?><option value="<?= (int)$r['restaurant_id'] ?>"
                    <?= (int)$row['restaurant_id'] === (int)$r['restaurant_id'] ? 'selected' : '' ?>>
                    <?= e($r['name']) ?></option><?php endforeach; ?>
            </select></label>
        <div class="two">
            <label>Reservation date<input type="date" name="reservation_date" id="reservation_date" required
                    value="<?= e($row['reservation_date']) ?>"></label>
            <label>Reservation time<input type="time" name="reservation_time" id="reservation_time" required min="07:00"
                    max="23:59" step="900" value="<?= e($row['reservation_time']) ?>"></label>
        </div>
        <label>Number of guests<input type="number" name="party_size" id="party_size" required min="1" max="20"
                value="<?= e($row['party_size']) ?>"><small id="astatus" role="status">Open 07:00 to midnight. We assign
                the best table for your party.</small></label>
        <button class="btn" type="submit"><?= $id ? 'Save changes' : 'Submit Reservation' ?></button>
        <button class="btn ghost" type="button" id="clear-booking-draft">Clear saved selection</button>
    </form>
</section>