<?php
session_start();
require_once 'config/db.php';

$p = $_GET['p'] ?? 'home';
$routes = [
    'home' => 'views/home.php',
    'login' => 'views/auth/login.php',
    'logout' => 'controllers/AuthController.php?action=logout',
    'register' => 'views/auth/register.php',
    'dashboard' => 'views/dashboard.php',
    'books' => 'views/books/index.php',
    'books_create' => 'views/books/create.php',
    'books_edit' => 'views/books/edit.php',
    'books_delete' => 'controllers/BookController.php?action=delete',
    'borrow' => 'controllers/BookController.php?action=borrow',
    'return' => 'controllers/BookController.php?action=return',
    'report' => 'controllers/BookController.php?action=report',
];

if (isset($routes[$p])) {
    $route = $routes[$p];
    if (strpos($route, '?') !== false) {
        list($file, $qs) = explode('?', $route, 2);
        parse_str($qs, $qs_arr);
        foreach ($qs_arr as $k => $v) { $_GET[$k] = $v; }
        include $file;
    } else {
        include $route;
    }
} else {
    http_response_code(404);
    echo 'Página não encontrada';
}
