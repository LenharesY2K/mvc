<?php
session_start();

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/TaskController.php';

function isAuthenticated(): bool
{
    return isset($_SESSION['user_id']);
}

function redirect(string $route): void
{
    header('Location: index.php?route=' . $route);
    exit;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function consumeFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

$route = $_GET['route'] ?? (isAuthenticated() ? 'dashboard' : 'login');
$publicRoutes = ['login', 'login_action', 'register', 'register_action'];

if (!in_array($route, $publicRoutes, true) && !isAuthenticated()) {
    redirect('login');
}

$authController = new AuthController();
$taskController = new TaskController();

switch ($route) {
    case 'login':
        if (isAuthenticated()) {
            redirect('dashboard');
        }

        $flash = consumeFlash();
        require __DIR__ . '/views/login.php';
        break;

    case 'login_action':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login');
        }

        if ($authController->login($_POST['email'] ?? '', $_POST['password'] ?? '')) {
            setFlash('success', 'Login realizado com sucesso.');
            redirect('dashboard');
        }

        redirect('login');
        break;

    case 'register':
        if (isAuthenticated()) {
            redirect('dashboard');
        }

        $flash = consumeFlash();
        require __DIR__ . '/views/register.php';
        break;

    case 'register_action':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('register');
        }

        if (
            $authController->register(
                $_POST['name'] ?? '',
                $_POST['email'] ?? '',
                $_POST['password'] ?? '',
                $_POST['password_confirmation'] ?? ''
            )
        ) {
            setFlash('success', 'Conta criada com sucesso.');
            redirect('dashboard');
        }

        redirect('register');
        break;

    case 'dashboard':
        $flash = consumeFlash();
        $editTaskId = isset($_GET['edit']) ? (int) $_GET['edit'] : null;
        $data = $taskController->dashboard((int) $_SESSION['user_id'], $editTaskId);
        $tasks = $data['tasks'];
        $taskToEdit = $data['taskToEdit'];
        require __DIR__ . '/views/dashboard.php';
        break;

    case 'task_store':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('dashboard');
        }

        $taskController->store((int) $_SESSION['user_id'], $_POST);
        redirect('dashboard');
        break;

    case 'task_update':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('dashboard');
        }

        $taskController->update((int) $_SESSION['user_id'], $_POST);
        redirect('dashboard');
        break;

    case 'task_delete':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('dashboard');
        }

        $taskController->delete((int) $_SESSION['user_id'], $_POST);
        redirect('dashboard');
        break;

    case 'logout':
        $authController->logout();
        redirect('login');
        break;

    default:
        redirect(isAuthenticated() ? 'dashboard' : 'login');
}
