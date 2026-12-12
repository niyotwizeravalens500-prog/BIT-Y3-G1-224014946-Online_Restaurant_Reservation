<?php
// Models: every query uses PDO prepared statements.
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }

// ---- users
function user_by_email(string $e) { return q('SELECT * FROM users WHERE email = ?', [$e])->fetch(); }
function user_get(int $id) { return q('SELECT user_id, username, email, role FROM users WHERE user_id = ?', [$id])->fetch(); }
function users_all(): array { return q('SELECT user_id, username, email, role, created_at FROM users ORDER BY user_id')->fetchAll(); }
function user_create(string $u, string $e, string $pw, string $role = 'customer'): void {
    q('INSERT INTO users (username, email, password_hash, role) VALUES (?,?,?,?)', [$u, $e, password_hash($pw, PASSWORD_DEFAULT), $role]);
}
function user_update(int $id, string $u, string $e, string $role): void {
    q('UPDATE users SET username=?, email=?, role=? WHERE user_id=?', [$u, $e, $role, $id]);
}
function user_delete(int $id): void { q('DELETE FROM users WHERE user_id = ?', [$id]); }

// ---- restaurants
function restaurants_search(string $t = ''): array {
    $l = '%' . $t . '%';
    return q('SELECT r.*, (SELECT COUNT(*) FROM `tables` t WHERE t.restaurant_id = r.restaurant_id) AS table_count
              FROM restaurants r WHERE r.name LIKE ? OR r.location LIKE ? ORDER BY r.name', [$l, $l])->fetchAll();
}
function restaurant_get(int $id) { return q('SELECT * FROM restaurants WHERE restaurant_id = ?', [$id])->fetch(); }
function restaurant_save(?int $id, string $n, string $l, string $p): void {
    $id ? q('UPDATE restaurants SET name=?, location=?, phone=? WHERE restaurant_id=?', [$n, $l, $p, $id])
        : q('INSERT INTO restaurants (name, location, phone) VALUES (?,?,?)', [$n, $l, $p]);
}
function restaurant_delete(int $id): void { q('DELETE FROM restaurants WHERE restaurant_id = ?', [$id]); }

// ---- tables
function tables_of(int $rid): array { return q('SELECT * FROM `tables` WHERE restaurant_id = ? ORDER BY table_number', [$rid])->fetchAll(); }
function table_get(int $id) { return q('SELECT * FROM `tables` WHERE table_id = ?', [$id])->fetch(); }
function table_save(?int $id, int $rid, int $num, int $cap, string $st): void {
    $id ? q('UPDATE `tables` SET table_number=?, capacity=?, status=? WHERE table_id=?', [$num, $cap, $st, $id])
        : q('INSERT INTO `tables` (restaurant_id, table_number, capacity, status) VALUES (?,?,?,?)', [$rid, $num, $cap, $st]);
}
function table_delete(int $id): void { q('DELETE FROM `tables` WHERE table_id = ?', [$id]); }
/** Tables that fit the party and have no active booking within 2 hours of $when. */
function tables_free(int $rid, string $when, int $size, int $ignore = 0): array {
    return q("SELECT t.* FROM `tables` t
        WHERE t.restaurant_id = ? AND t.status = 'available' AND t.capacity >= ?
        AND NOT EXISTS (SELECT 1 FROM reservations r WHERE r.table_id = t.table_id
            AND r.status IN ('pending','confirmed') AND r.reservation_id <> ?
            AND r.reservation_time > DATE_SUB(?, INTERVAL 2 HOUR) AND r.reservation_time < DATE_ADD(?, INTERVAL 2 HOUR))
        ORDER BY t.capacity, t.table_number", [$rid, $size, $ignore, $when, $when])->fetchAll();
}

// ---- reservations
const RES_SELECT = 'SELECT rs.*, t.table_number, t.capacity, t.restaurant_id, r.name AS restaurant
    FROM reservations rs JOIN `tables` t ON t.table_id = rs.table_id JOIN restaurants r ON r.restaurant_id = t.restaurant_id';
function reservations_list(?int $uid = null): array {
    return $uid ? q(RES_SELECT . ' WHERE rs.user_id = ? ORDER BY rs.reservation_time DESC', [$uid])->fetchAll()
                : q(RES_SELECT . ' ORDER BY rs.reservation_time DESC')->fetchAll();
}
function reservation_get(int $id) { return q(RES_SELECT . ' WHERE rs.reservation_id = ?', [$id])->fetch(); }
function reservation_create(?int $uid, int $tid, string $n, string $p, string $when, int $size): void {
    q('INSERT INTO reservations (user_id, table_id, customer_name, customer_phone, reservation_time, party_size) VALUES (?,?,?,?,?,?)', [$uid, $tid, $n, $p, $when, $size]);
}
function reservation_update(int $id, int $tid, string $n, string $p, string $when, int $size): void {
    q('UPDATE reservations SET table_id=?, customer_name=?, customer_phone=?, reservation_time=?, party_size=? WHERE reservation_id=?', [$tid, $n, $p, $when, $size, $id]);
}
function reservation_status(int $id, string $st): void { q('UPDATE reservations SET status = ? WHERE reservation_id = ?', [$st, $id]); }
function reservation_delete(int $id): void { q('DELETE FROM reservations WHERE reservation_id = ?', [$id]); }

// ---- menu
function menu_search(string $t = ''): array {
    $l = '%' . $t . '%';
    return q('SELECT * FROM menu_items WHERE available = 1 AND (name LIKE ? OR category LIKE ?) ORDER BY category, name', [$l, $l])->fetchAll();
}
function menu_all(): array { return q('SELECT * FROM menu_items ORDER BY category, name')->fetchAll(); }
function menu_get(int $id) { return q('SELECT * FROM menu_items WHERE item_id = ?', [$id])->fetch(); }
function menu_save(?int $id, string $name, string $description, int $price, string $category, string $image, int $popular, int $available): void {
    $id
        ? q('UPDATE menu_items SET name=?, description=?, price=?, category=?, image=?, popular=?, available=? WHERE item_id=?', [$name, $description, $price, $category, $image, $popular, $available, $id])
        : q('INSERT INTO menu_items (name, description, price, category, image, popular, available) VALUES (?,?,?,?,?,?,?)', [$name, $description, $price, $category, $image, $popular, $available]);
}
function menu_delete(int $id): void { q('DELETE FROM menu_items WHERE item_id = ?', [$id]); }
function menu_popular(): array { return q('SELECT * FROM menu_items WHERE available = 1 AND popular = 1 ORDER BY item_id LIMIT 4')->fetchAll(); }
