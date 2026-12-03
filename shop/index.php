<?php
// Front controller: every request comes through here.
// Example URLs: index.php?page=products  |  index.php?page=cart
session_start();

require_once 'config/config.php';
require_once 'core/Database.php';
require_once 'core/Controller.php';

$page = $_GET['page'] ?? 'products';
$action = $_GET['action'] ?? 'index';

switch ($page) {
    case 'cart':
        require_once 'controllers/CartController.php';
        $controller = new CartController();
        $allowedActions = ['index', 'checkout'];
        break;
    case 'products':
    default:
        require_once 'controllers/ProductController.php';
        $controller = new ProductController();
        $allowedActions = ['index'];
        break;
}

//Only run methods on the allowed list
if (!in_array($action, $allowedActions)) {
    $action = 'index';
}

$controller->$action();
