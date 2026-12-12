<?php


/** Smallest free table that fits the party (tables_free is ordered by capacity); keeps $prefer if still free. */
function svc_pick_table(int $rid, string $when, int $size, int $ignore = 0, int $prefer = 0): ?int {
    $free = tables_free($rid, $when, $size, $ignore);
    foreach ($free as $t) if ((int)$t['table_id'] === $prefer) return $prefer;
    return $free ? (int)$free[0]['table_id'] : null;
}

/** Create or update a booking inside a transaction. Returns [ok, message]. */
function svc_book(?int $uid, int $rid, string $name, string $phone, string $when, int $size, int $id = 0): array {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        q('SELECT table_id FROM `tables` WHERE restaurant_id = ? FOR UPDATE', [$rid]);   // lock: no two guests get the same table
        $old = $id ? reservation_get($id) : null;
        $tid = svc_pick_table($rid, $when, $size, $id, $old ? (int)$old['table_id'] : 0);
        if (!$tid) { $pdo->rollBack(); return [false, 'No table is free at that time for your party size. Try another time.']; }
        $id ? reservation_update($id, $tid, $name, $phone, $when, $size) : reservation_create($uid, $tid, $name, $phone, $when, $size);
        $pdo->commit();
        return [true, ''];
    } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}

function svc_stats(): array {
    return q("SELECT (SELECT COUNT(*) FROM users WHERE role = 'customer') AS customers,
                     (SELECT COUNT(*) FROM restaurants) AS restaurants,
                     (SELECT COUNT(*) FROM `tables`) AS tables_total,
                     (SELECT COUNT(*) FROM reservations) AS reservations")->fetch();
}
/** JOIN + GROUP BY: bookings and guests per restaurant (cancelled ones ignored). */
function svc_report_by_restaurant(): array {
    return q("SELECT r.name, COUNT(rs.reservation_id) AS bookings, COALESCE(SUM(rs.party_size), 0) AS guests
        FROM restaurants r LEFT JOIN `tables` t ON t.restaurant_id = r.restaurant_id
        LEFT JOIN reservations rs ON rs.table_id = t.table_id AND rs.status <> 'cancelled'
        GROUP BY r.restaurant_id, r.name ORDER BY bookings DESC")->fetchAll();
}
/** GROUP BY + HAVING: tables booked more than once. */
function svc_report_busy_tables(): array {
    return q("SELECT r.name AS restaurant, t.table_number, COUNT(*) AS bookings
        FROM reservations rs JOIN `tables` t ON t.table_id = rs.table_id JOIN restaurants r ON r.restaurant_id = t.restaurant_id
        GROUP BY t.table_id, t.table_number, r.name HAVING COUNT(*) > 1 ORDER BY bookings DESC LIMIT 5")->fetchAll();
}
/** Subquery: guests who booked more often than the average guest. */
function svc_report_repeat_guests(): array {
    return q("SELECT customer_name, COUNT(*) AS bookings FROM reservations GROUP BY customer_name
        HAVING COUNT(*) > (SELECT AVG(c) FROM (SELECT COUNT(*) AS c FROM reservations GROUP BY customer_name) x)
        ORDER BY bookings DESC")->fetchAll();
}