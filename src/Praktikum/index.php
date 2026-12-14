<?php
declare(strict_types=1);

require_once 'App/Core/Router.php';
require_once 'App/Core/DebugHelper.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Routing light:
// .htaccess rewrites "/something" to "index.php?url=something"
$router = new Router();
$route = $router->getRoute();

switch ($route['base']) {
    case '':
    case 'order':
        require_once 'App/Controller/OrderController.php';
        $controller = new OrderController();
        break;

    case 'baker':
        require_once 'App/Controller/BakerController.php';
        $controller = new BakerController();
        break;

    case 'driver':
        require_once 'App/Controller/DriverController.php';
        $controller = new DriverController();
        break;

    case 'customer':
        require_once 'App/Controller/CustomerController.php';
        $controller = new CustomerController();
        break;
    case 'api':
    require_once 'App/Controller/ApiController.php';
    $controller = new ApiController($route);
    break;
    case 'login':
        require_once 'App/Controller/LoginController.php';
        $controller = new LoginController();
        break;

    case 'logout':
        require_once 'App/Controller/LogoutController.php';
        $controller = new LogoutController();
        break;
    default:
        http_response_code(404);
        echo '<h1>404 - Page not found</h1>';
        exit;
}

try {
    $controller->handleRequest();
} catch (Exception $e) {
    header("Content-type: text/html; charset=UTF-8");
    echo "<h1>Unexpected error occurred</h1>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
