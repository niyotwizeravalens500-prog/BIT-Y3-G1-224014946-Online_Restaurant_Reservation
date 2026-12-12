<?php
declare(strict_types=1);

namespace Restaurantly\Core;

/** Small front-controller router for the page actions in controllers.php. */
final class Router
{
    /** @param list<string> $routes */
    public static function dispatch(string $page, array $routes): void
    {
        if (!in_array($page, $routes, true)) {
            http_response_code(404);
            \render('404');
            return;
        }

        $action = 'h_' . $page;
        if (!is_callable($action)) {
            http_response_code(404);
            \render('404');
            return;
        }

        $action();
    }
}
