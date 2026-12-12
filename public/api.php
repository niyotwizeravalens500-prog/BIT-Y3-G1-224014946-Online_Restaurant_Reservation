<?php
// JSON API. Every response: {"ok":bool,"data":...} or {"ok":false,"error":"..."} with a meaningful HTTP status.
//  GET  api.php?action=search&q=         200 | 405                    (public: menu search)
//  GET  api.php?action=availability&restaurant_id=&date=&time=&size=&ignore=   200 | 401 | 422
//  POST api.php?action=status   {"id":1,"status":"confirmed"}  header X-CSRF-Token   200 | 401 | 403 | 404 | 422
require __DIR__ . '/../core/bootstrap.php';
require __DIR__ . '/../models/models.php';
header('Content-Type: application/json; charset=utf-8');
function out(int $code, array $p): never { http_response_code($code); echo json_encode($p, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); exit; }
function fail(int $code, string $m): never { out($code, ['ok' => false, 'error' => $m]); }
try {
    $action = $_GET['action'] ?? ''; $m = $_SERVER['REQUEST_METHOD'];
    if ($action === 'search') {
        if ($m !== 'GET') fail(405, 'Use GET');
        out(200, ['ok' => true, 'data' => menu_search(trim($_GET['q'] ?? ''))]);
    }
    if ($action === 'availability') {
        if ($m !== 'GET') fail(405, 'Use GET');
        if (!user()) fail(401, 'Login required');
        $date = (string)($_GET['date'] ?? '');
        $time = (string)($_GET['time'] ?? '');
        $rid = filter_var($_GET['restaurant_id'] ?? null, FILTER_VALIDATE_INT);
        $size = filter_var($_GET['size'] ?? null, FILTER_VALIDATE_INT);
        $validDate = DateTime::createFromFormat('!Y-m-d', $date);
        $validTime = DateTime::createFromFormat('!H:i', $time);
        if (!$validDate || $validDate->format('Y-m-d') !== $date ||
            !$validTime || $validTime->format('H:i') !== $time ||
            !$rid || !$size || $size < 1 || $size > 20 || !restaurant_get($rid)) {
            fail(422, 'Invalid restaurant, date, time or party size');
        }
        $ts = strtotime($date . ' ' . $time);
        if ($ts < time() + 1800) fail(422, 'Reservations must be at least 30 minutes in the future');
        $hour = (int)date('G', $ts);
        if ($hour < 7 || $hour >= 24) fail(422, 'Reservations are accepted between 07:00 and 23:59');
        out(200, ['ok' => true, 'data' => ['count' => count(tables_free($rid, date('Y-m-d H:i:s', $ts), $size, (int)($_GET['ignore'] ?? 0)))]]);
    }
    if ($action === 'status') {
        if ($m !== 'POST') fail(405, 'Use POST');
        if (!user()) fail(401, 'Login required');
        if (!is_staff()) fail(403, 'Staff only');
        if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) fail(403, 'Invalid CSRF token');
        $b = json_decode(file_get_contents('php://input'), true) ?: [];
        $st = $b['status'] ?? '';
        if (!in_array($st, ['pending', 'confirmed', 'cancelled', 'completed'], true)) fail(422, 'Invalid status');
        if (!reservation_get((int)($b['id'] ?? 0))) fail(404, 'Reservation not found');
        reservation_status((int)$b['id'], $st);
        out(200, ['ok' => true, 'data' => ['id' => (int)$b['id'], 'status' => $st]]);
    }
    fail(404, 'Unknown action');
} catch (PDOException $ex) { error_log($ex->getMessage()); fail(500, 'Server error'); }
