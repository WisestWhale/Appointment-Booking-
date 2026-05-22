<?php
declare(strict_types=1);

use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require __DIR__ . '/../vendor/autoload.php';


$httpMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = $uri ?: '/';

if ($uri !== '/' && str_ends_with($uri, '/')) {
    $uri = rtrim($uri, '/');
}

$dispatcher = simpleDispatcher(function (RouteCollector $r) {
    $r->addRoute('GET',  '/profile',          'App\\Controllers\\UserController@profileForm');
    $r->addRoute('POST', '/profile',          'App\\Controllers\\UserController@updateProfile');
    $r->addRoute('POST', '/profile/password', 'App\\Controllers\\UserController@changePassword');

    $r->addRoute('GET',  '/users/create', 'App\\Controllers\\UserController@registerForm');
    $r->addRoute('POST', '/users/create', 'App\\Controllers\\UserController@register');


    $r->addRoute('GET',  '/register', 'App\\Controllers\\UserController@registerForm');
    $r->addRoute('POST', '/register', 'App\\Controllers\\UserController@register');

    $r->addRoute('GET',  '/login',  'App\\Controllers\\AuthController@loginForm');
    $r->addRoute('POST', '/login',  'App\\Controllers\\AuthController@login');
    $r->addRoute('POST', '/logout', 'App\\Controllers\\AuthController@logout');

    $r->addRoute('GET', '/dashboard', 'App\\Controllers\\DashboardController@index');

    $r->addRoute('GET',  '/appointments', 'App\\Controllers\\AppointmentController@index');
    $r->addRoute('GET',  '/appointments/create', 'App\\Controllers\\AppointmentController@createForm');
    $r->addRoute('POST', '/appointments/create', 'App\\Controllers\\AppointmentController@create');

    $r->addRoute('POST', '/appointments/{id:\d+}/cancel', 'App\\Controllers\\AppointmentController@cancel');
    $r->addRoute('GET',  '/appointments/{id:\d+}/reschedule', 'App\\Controllers\\AppointmentController@rescheduleForm');
    $r->addRoute('POST', '/appointments/{id:\d+}/reschedule', 'App\\Controllers\\AppointmentController@reschedule');

    $r->addRoute('GET',  '/admin/analytics',           'App\\Controllers\\AdminAnalyticsController@index');

    $r->addRoute('GET',  '/admin/services',             'App\\Controllers\\AdminServiceController@index');
    $r->addRoute('POST', '/admin/services/create',      'App\\Controllers\\AdminServiceController@create');
    $r->addRoute('POST', '/admin/services/{id:\d+}',    'App\\Controllers\\AdminServiceController@update');
    $r->addRoute('POST', '/admin/services/{id:\d+}/toggle', 'App\\Controllers\\AdminServiceController@toggle');

    $r->addRoute('GET',  '/admin/appointments/export',  'App\\Controllers\\AdminAppointmentController@export');
    $r->addRoute('GET',  '/admin/appointments', 'App\\Controllers\\AdminAppointmentController@index');
    $r->addRoute('POST', '/admin/appointments/{id:\d+}/approve', 'App\\Controllers\\AdminAppointmentController@approve');
    $r->addRoute('POST', '/admin/appointments/{id:\d+}/reject',  'App\\Controllers\\AdminAppointmentController@reject');
    $r->addRoute('POST', '/admin/appointments/{id:\d+}/status',  'App\\Controllers\\AdminAppointmentController@updateStatus');
    $r->addRoute('POST', '/admin/appointments/{id:\d+}/take', 'App\\Controllers\\AdminAppointmentController@take');

    $r->addRoute('GET',  '/admin/users', 'App\\Controllers\\AdminUserController@index');
    $r->addRoute('GET',  '/admin/users/create', 'App\\Controllers\\AdminUserController@createForm');
    $r->addRoute('POST', '/admin/users/create', 'App\\Controllers\\AdminUserController@create');
    $r->addRoute('POST', '/admin/users/{id:\d+}/role', 'App\\Controllers\\AdminUserController@updateRole');
    $r->addRoute('GET',  '/admin/users/{id:\d+}', 'App\\Controllers\\AdminUserController@show');
    $r->addRoute('POST', '/admin/users/{id:\d+}', 'App\\Controllers\\AdminUserController@update');
    $r->addRoute('GET', '/api/appointments', 'App\\Controllers\\ApiAppointmentController@index');

    $r->addRoute('GET',  '/appointments/{id:\d+}/pay', 'App\\Controllers\\PaymentController@checkout');
    $r->addRoute('POST', '/appointments/{id:\d+}/pay', 'App\\Controllers\\PaymentController@process');
    $r->addRoute('GET',  '/payments/success',           'App\\Controllers\\PaymentController@success');
    $r->addRoute('GET',  '/payments/{id}/invoice',      'App\\Controllers\\PaymentController@invoiceDownload');
    $r->addRoute('GET',  '/admin/payments',             'App\\Controllers\\PaymentController@adminIndex');

    $r->addRoute('GET',  '/uploads/{file}',             'App\\Controllers\\AppointmentController@servePhoto');

    $r->addRoute('GET',  '/track/{token}',              'App\\Controllers\\TrackController@show');

    $r->addRoute('GET',  '/appointments/{id:\d+}/thread', 'App\\Controllers\\MessageController@thread');
    $r->addRoute('POST', '/appointments/{id:\d+}/thread', 'App\\Controllers\\MessageController@send');


    $r->addRoute('GET', '/', function () {
        header('Location: /login');
        exit;
    });
});

$routeInfo = $dispatcher->dispatch($httpMethod, $uri);

switch ($routeInfo[0]) {
    case FastRoute\Dispatcher::NOT_FOUND:
        http_response_code(404);
        echo "Not Found\n\n";
        echo "Debug:\n";
        echo "Method: " . $httpMethod . "\n";
        echo "URI: " . $uri . "\n";
        exit;

    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        http_response_code(405);
        echo "Method Not Allowed\n\n";
        echo "Debug:\n";
        echo "Method: " . $httpMethod . "\n";
        echo "URI: " . $uri . "\n";
        echo "Allowed: " . implode(', ', $routeInfo[1]) . "\n";
        exit;

    case FastRoute\Dispatcher::FOUND:
        $handler = $routeInfo[1];
        $vars    = $routeInfo[2];

        if (is_callable($handler)) {
            $handler($vars);
            exit;
        }

        if (!is_string($handler) || strpos($handler, '@') === false) {
            throw new Exception('Invalid handler');
        }

        [$class, $method] = explode('@', $handler, 2);

        if (!class_exists($class)) {
            throw new Exception("Controller not found: $class");
        }

        $controller = new $class();

        if (!method_exists($controller, $method)) {
            throw new Exception("Method not found: $class::$method");
        }

        $controller->$method($vars);
        exit;
}
