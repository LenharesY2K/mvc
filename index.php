<?php
session_start();

require_once 'controllers/productController.php';
require_once 'controllers/gamesController.php';
require_once 'controllers/loginController.php';

$route = $_GET['route'] ?? 'index';

$publicRoutes = ['login', 'login_action'];

function isAuth()
{
    return isset($_SESSION['user_id']);
}

if (!in_array($route, $publicRoutes) && !isAuth()) {
    header('Location: index.php?route=login');
    exit;
}

switch ($route) {

    case 'products':
        $controller = new productController();
        $products = $controller->list();
        require __DIR__ . '/views/pages/product_list.php';
        break;

    case 'games':
        $controller = new gamesController();
        $games = $controller->list();
        require __DIR__ . '/views/pages/games_list.php';
        break;

    case 'login':
        require __DIR__ . '/views/pages/login.php';
        break;

    case 'login_action':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=login');
            exit;
        }

        $controller = new loginController();

        $success = $controller->login($_POST['email'], $_POST['password']);

        if ($success) {
            header('Location: index.php?route=index');
            exit;
        } else {
            header('Location: index.php?route=login&error=1');
            exit;
        }
            break;

    case 'index':
        require __DIR__ . '/views/pages/galvani_aulas.php';
        break;

    case 'logout':
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?route=login');
        exit;
        break;

    default:
        echo "Página inicial";
        break;
}
