<?php
// Front controller: index.php?page=<route>
require __DIR__ . '/../core/bootstrap.php';
require __DIR__ . '/../models/models.php';
require __DIR__ . '/../services/services.php';
require __DIR__ . '/../controllers/controllers.php';

$routes = ['home', 'about', 'menu', 'menu_items', 'menu_item_form', 'menu_item_delete', 'contact', 'our_restaurants', 'dashboard', 'register', 'login', 'logout', 'restaurants', 'restaurant_form', 'restaurant_delete', 'tables', 'table_form',
           'table_delete', 'reserve', 'reservations', 'reservation_status', 'reservation_delete', 'users', 'user_form', 'user_delete'];
$page = (string)($_GET['page'] ?? 'home');
try {
    \Restaurantly\Core\Router::dispatch($page, $routes);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    render('error');
}
