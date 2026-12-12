<?php
// Controllers: one function per route. Validation is always done server-side.
const RES_STATUSES = ['pending', 'confirmed', 'cancelled', 'completed'];
const MENU_CATEGORIES = ['Starters', 'Mains', 'Desserts', 'Drinks'];
function post(string $k): string { return trim((string)($_POST[$k] ?? '')); }

function h_home(): void { render('home', ['dishes' => menu_popular()]); }
function h_about(): void { render('about'); }
function h_menu(): void { render('menu', ['items' => menu_search(trim($_GET['q'] ?? ''))]); }
function h_menu_items(): void { require_staff(); render('menu_items', ['items' => menu_all()]); }
function h_menu_item_form(): void {
    require_staff();
    $id = (int)($_GET['id'] ?? 0);
    $row = $id ? menu_get($id) : ['name' => '', 'description' => '', 'price' => '', 'category' => 'Mains', 'image' => 'beef-steak.jpg', 'popular' => 0, 'available' => 1];
    if (!$row) redirect('menu_items');
    $err = [];
    $images = array_map('basename', glob(BASE . '/assets/img/*') ?: []);
    if (is_post()) {
        csrf_check();
        $row = [
            'name' => post('name'),
            'description' => post('description'),
            'price' => post('price'),
            'category' => post('category'),
            'image' => post('image'),
            'popular' => isset($_POST['popular']) ? 1 : 0,
            'available' => isset($_POST['available']) ? 1 : 0,
        ];
        $price = filter_var($row['price'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]);
        if (mb_strlen($row['name']) < 2 || mb_strlen($row['name']) > 80) $err[] = 'Name must be 2-80 characters.';
        if (mb_strlen($row['description']) < 2 || mb_strlen($row['description']) > 200) $err[] = 'Description must be 2-200 characters.';
        if ($price === false) $err[] = 'Price must be a whole number from 0 to 2,147,483,647.';
        if (!in_array($row['category'], MENU_CATEGORIES, true)) $err[] = 'Choose a valid menu category.';
        if (!in_array($row['image'], $images, true)) $err[] = 'Choose an image from the available menu photos.';
        if (!$err) {
            menu_save($id ?: null, $row['name'], $row['description'], $price, $row['category'], $row['image'], $row['popular'], $row['available']);
            flash('success', $id ? 'Menu item updated.' : 'Menu item added.');
            redirect('menu_items');
        }
    }
    render('menu_item_form', compact('row', 'err', 'id', 'images'));
}
function h_menu_item_delete(): void {
    require_staff();
    if (is_post()) {
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        if (menu_get($id)) {
            menu_delete($id);
            flash('success', 'Menu item deleted.');
        } else {
            flash('error', 'Menu item not found.');
        }
    }
    redirect('menu_items');
}
function h_contact(): void { render('contact', ['restaurants' => restaurants_search()]); }
function h_our_restaurants(): void { render('our_restaurants', ['restaurants' => restaurants_search()]); }

function h_register(): void {
    if (user()) redirect('home');
    $err = []; $in = ['username' => '', 'email' => ''];
    if (is_post()) {
        csrf_check();
        $in = ['username' => post('username'), 'email' => post('email')];
        $pw = (string)($_POST['password'] ?? '');
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $in['username'])) $err[] = 'Username must be 3-30 letters, digits or underscores.';
        if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Enter a valid email address.';
        if (strlen($pw) < 8 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/\d/', $pw)) $err[] = 'Password needs 8+ characters with letters and digits.';
        if ($pw !== (string)($_POST['password2'] ?? '')) $err[] = 'Passwords do not match.';
        if (!$err && q('SELECT 1 FROM users WHERE email = ? OR username = ?', [$in['email'], $in['username']])->fetch()) $err[] = 'That username or email is already registered.';
        if (!$err) { user_create($in['username'], $in['email'], $pw); flash('success', 'Account created. You can log in now.'); redirect('login'); }
    }
    render('register', compact('err', 'in'));
}

function h_login(): void {
    if (user()) redirect('home');
    $err = []; $email = '';
    if (is_post()) {
        csrf_check();
        $email = post('email');
        $u = user_by_email($email);
        if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int)$u['user_id'], 'username' => $u['username'], 'role' => $u['role']];
            flash('success', 'Welcome back, ' . $u['username'] . '.');
            redirect($u['role'] === 'staff' ? 'dashboard' : 'home');
        }
        $err[] = 'Email or password is incorrect.';
    }
    render('login', compact('err', 'email'));
}

function h_logout(): void {
    if (is_post()) { csrf_check(); $_SESSION = []; session_destroy(); session_start(); flash('success', 'You are logged out.'); }
    redirect('home');
}

// ---------- restaurants (staff CRUD)
function h_restaurants(): void { require_staff(); render('restaurants', ['rows' => restaurants_search()]); }

function h_restaurant_form(): void {
    require_staff();
    $id = (int)($_GET['id'] ?? 0);
    $row = $id ? restaurant_get($id) : ['name' => '', 'location' => '', 'phone' => ''];
    if (!$row) redirect('restaurants');
    $err = [];
    if (is_post()) {
        csrf_check();
        $row = ['name' => post('name'), 'location' => post('location'), 'phone' => post('phone')];
        if (mb_strlen($row['name']) < 2 || mb_strlen($row['name']) > 100) $err[] = 'Name must be 2-100 characters.';
        if (mb_strlen($row['location']) < 3 || mb_strlen($row['location']) > 150) $err[] = 'Location must be 3-150 characters.';
        if (!preg_match('/^\+?[0-9 ]{9,15}$/', $row['phone'])) $err[] = 'Phone must be 9-15 digits (optional leading +).';
        if (!$err) { restaurant_save($id ?: null, $row['name'], $row['location'], $row['phone']); flash('success', 'Restaurant saved.'); redirect('restaurants'); }
    }
    render('restaurant_form', compact('row', 'err', 'id'));
}

function h_restaurant_delete(): void {
    require_staff();
    if (is_post()) { csrf_check(); restaurant_delete((int)($_POST['id'] ?? 0)); flash('success', 'Restaurant and its tables were deleted.'); }
    redirect('restaurants');
}

// ---------- tables (staff CRUD)
function h_tables(): void {
    require_staff();
    $r = restaurant_get((int)($_GET['restaurant_id'] ?? 0));
    if (!$r) redirect('restaurants');
    render('tables', ['r' => $r, 'rows' => tables_of((int)$r['restaurant_id'])]);
}

function h_table_form(): void {
    require_staff();
    $id = (int)($_GET['id'] ?? 0);
    $rid = (int)($_GET['restaurant_id'] ?? 0);
    $row = ['table_number' => '', 'capacity' => 2, 'status' => 'available'];
    if ($id) { $t = table_get($id); if (!$t) redirect('restaurants'); $row = $t; $rid = (int)$t['restaurant_id']; }
    $r = restaurant_get($rid);
    if (!$r) redirect('restaurants');
    $err = [];
    if (is_post()) {
        csrf_check();
        $row = ['table_number' => post('table_number'), 'capacity' => post('capacity'), 'status' => post('status')];
        $n = filter_var($row['table_number'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 999]]);
        $c = filter_var($row['capacity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);
        if ($n === false) $err[] = 'Table number must be 1-999.';
        if ($c === false) $err[] = 'Capacity must be 1-20.';
        if (!in_array($row['status'], ['available', 'unavailable'], true)) $err[] = 'Invalid status.';
        if (!$err && q('SELECT 1 FROM `tables` WHERE restaurant_id = ? AND table_number = ? AND table_id <> ?', [$rid, $n, $id])->fetch()) $err[] = 'That table number already exists here.';
        if (!$err) { table_save($id ?: null, $rid, $n, $c, $row['status']); flash('success', 'Table saved.'); redirect('tables', ['restaurant_id' => $rid]); }
    }
    render('table_form', compact('row', 'err', 'id', 'r'));
}

function h_table_delete(): void {
    require_staff();
    $rid = 0;
    if (is_post()) { csrf_check(); $t = table_get((int)($_POST['id'] ?? 0)); if ($t) { $rid = (int)$t['restaurant_id']; table_delete((int)$t['table_id']); flash('success', 'Table deleted.'); } }
    $rid ? redirect('tables', ['restaurant_id' => $rid]) : redirect('restaurants');
}

// ---------- reservations
function h_reserve(): void {
    require_login();
    $id = (int)($_GET['id'] ?? 0);
    $row = ['restaurant_id' => (int)($_GET['restaurant_id'] ?? 0), 'customer_name' => user()['username'], 'customer_phone' => '', 'reservation_date' => '', 'reservation_time' => '19:00', 'party_size' => 2];
    if ($id) {
        $x = reservation_get($id);
        if (!$x || (!is_staff() && (int)$x['user_id'] !== user()['id'])) { http_response_code(403); exit('403 - Not your reservation.'); }
        if (in_array($x['status'], ['cancelled', 'completed'], true) && !is_staff()) { flash('error', 'Closed reservations cannot be edited.'); redirect('reservations'); }
        $ts = strtotime($x['reservation_time']);
        $row = array_merge($x, ['reservation_date' => date('Y-m-d', $ts), 'reservation_time' => date('H:i', $ts)]);
    }
    $err = [];
    if (is_post()) {
        csrf_check();
        $row = ['restaurant_id' => (int)($_POST['restaurant_id'] ?? 0), 'customer_name' => post('customer_name'), 'customer_phone' => post('customer_phone'),
                'reservation_date' => post('reservation_date'), 'reservation_time' => post('reservation_time'), 'party_size' => post('party_size')];
        if (mb_strlen($row['customer_name']) < 2 || mb_strlen($row['customer_name']) > 80) $err[] = 'Name must be 2-80 characters.';
        if (!preg_match('/^\+?[0-9 ]{9,15}$/', $row['customer_phone'])) $err[] = 'Phone must be 9-15 digits (optional leading +).';
        if (!restaurant_get($row['restaurant_id'])) $err[] = 'Choose a restaurant.';
        $size = filter_var($row['party_size'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);
        if ($size === false) $err[] = 'Guests must be between 1 and 20.';
        $dateObj = DateTime::createFromFormat('!Y-m-d', $row['reservation_date']);
        $timeObj = DateTime::createFromFormat('!H:i', $row['reservation_time']);
        $validDate = $dateObj && $dateObj->format('Y-m-d') === $row['reservation_date'];
        $validTime = $timeObj && $timeObj->format('H:i') === $row['reservation_time'];
        $ts = ($validDate && $validTime) ? strtotime($row['reservation_date'] . ' ' . $row['reservation_time']) : false;
        if (!$ts) $err[] = 'Choose a valid date and time.';
        elseif ($ts < time() + 1800) $err[] = 'Reservations must be at least 30 minutes from now.';
        elseif ((int)date('G', $ts) < 7 || (int)date('G', $ts) >= 24) $err[] = 'We take reservations between 07:00 and 23:59.';
        if (!$err) {
            [$booked, $msg] = svc_book(user()['id'], $row['restaurant_id'], $row['customer_name'], $row['customer_phone'], date('Y-m-d H:i:s', $ts), $size, $id);
            if ($booked) { flash('success', $id ? 'Reservation updated.' : 'Reservation received! A table is held for you; staff will confirm it shortly.'); redirect('reservations'); }
            $err[] = $msg;
        }
    }
    render('reservation_form', ['row' => $row, 'err' => $err, 'id' => $id, 'restaurants' => restaurants_search()]);
}

function h_reservations(): void {
    require_login();
    render('reservations', ['rows' => reservations_list(is_staff() ? null : user()['id'])]);
}

function h_reservation_status(): void {
    require_login();
    if (is_post()) {
        csrf_check();
        $x = reservation_get((int)($_POST['id'] ?? 0)); $st = post('status');
        $own = $x && (int)$x['user_id'] === user()['id'];
        if ($x && in_array($st, RES_STATUSES, true) && (is_staff() || ($own && $st === 'cancelled'))) { reservation_status((int)$x['reservation_id'], $st); flash('success', 'Reservation marked ' . $st . '.'); }
        else flash('error', 'You cannot make that change.');
    }
    redirect('reservations');
}

function h_reservation_delete(): void {
    require_staff();
    if (is_post()) { csrf_check(); reservation_delete((int)($_POST['id'] ?? 0)); flash('success', 'Reservation deleted.'); }
    redirect('reservations');
}

// ---------- users (staff CRUD)
function h_users(): void { require_staff(); render('users', ['rows' => users_all()]); }

function h_user_form(): void {
    require_staff();
    $id = (int)($_GET['id'] ?? 0);
    $row = $id ? user_get($id) : ['user_id' => 0, 'username' => '', 'email' => '', 'role' => 'customer'];
    if (!$row) redirect('users');
    $err = [];
    if (is_post()) {
        csrf_check();
        $row = ['user_id' => $id, 'username' => post('username'), 'email' => post('email'), 'role' => post('role')];
        $pw = (string)($_POST['password'] ?? '');
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $row['username'])) $err[] = 'Username must be 3-30 letters, digits or underscores.';
        if (!filter_var($row['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Enter a valid email address.';
        if (!in_array($row['role'], ['customer', 'staff'], true)) $err[] = 'Invalid role.';
        if (!$id && (strlen($pw) < 8 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/\d/', $pw))) $err[] = 'Password needs 8+ characters with letters and digits.';
        if ($id && $id === user()['id'] && $row['role'] !== 'staff') $err[] = 'You cannot remove your own staff role.';
        if (!$err && q('SELECT 1 FROM users WHERE (email = ? OR username = ?) AND user_id <> ?', [$row['email'], $row['username'], $id])->fetch()) $err[] = 'Username or email already used.';
        if (!$err) {
            $id ? user_update($id, $row['username'], $row['email'], $row['role']) : user_create($row['username'], $row['email'], $pw, $row['role']);
            flash('success', $id ? 'User updated.' : 'User added.'); redirect('users');
        }
    }
    render('user_form', compact('row', 'err', 'id'));
}

function h_dashboard(): void {
    require_staff();
    render('dashboard', ['s' => svc_stats(), 'byRest' => svc_report_by_restaurant(), 'busy' => svc_report_busy_tables(), 'repeat' => svc_report_repeat_guests()]);
}

function h_user_delete(): void {
    require_staff();
    if (is_post()) {
        csrf_check(); $id = (int)($_POST['id'] ?? 0);
        if ($id === user()['id']) flash('error', 'You cannot delete your own account.');
        else { user_delete($id); flash('success', 'User deleted.'); }
    }
    redirect('users');
}