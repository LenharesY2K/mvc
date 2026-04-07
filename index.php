<?php
session_start();

require_once __DIR__ . '/controllers/loginController.php';
require_once __DIR__ . '/controllers/taskController.php';

function isAuth(): bool
{
    return isset($_SESSION['user_id']);
}

function redirect(string $route, array $params = []): void
{
    $query = http_build_query(array_merge(['route' => $route], $params));
    header('Location: index.php?' . $query);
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

function setOldInput(array $data): void
{
    $_SESSION['old_input'] = $data;
}

function consumeOldInput(): array
{
    $oldInput = $_SESSION['old_input'] ?? [];
    unset($_SESSION['old_input']);

    return $oldInput;
}

$route = $_GET['route'] ?? (isAuth() ? 'welcome' : 'login');
$publicRoutes = ['login', 'login_action', 'register', 'register_action'];

if (!in_array($route, $publicRoutes, true) && !isAuth()) {
    redirect('login');
}

$authController = new loginController();
$taskController = new taskController();

switch ($route) {
    case 'login':
        if (isAuth()) {
            redirect('welcome');
        }

        $title = 'Login';
        $flash = consumeFlash();
        $oldInput = consumeOldInput();
        require __DIR__ . '/views/pages/login.php';
        break;

    case 'login_action':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login');
        }

        if ($authController->login($_POST['email'] ?? '', $_POST['password'] ?? '')) {
            setFlash('success', 'Login realizado com sucesso.');
            redirect('welcome');
        }

        redirect('login');
        break;

    case 'register':
        if (isAuth()) {
            redirect('dashboard');
        }

        $title = 'Cadastro';
        $flash = consumeFlash();
        $oldInput = consumeOldInput();
        require __DIR__ . '/views/pages/register.php';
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

    case 'welcome':
    case 'index':
        $title = 'Boas-vindas';
        $flash = consumeFlash();
        require __DIR__ . '/views/pages/welcome.php';
        break;

    case 'dashboard':
        $title = 'Minhas tarefas';
        $flash = consumeFlash();
        $editTaskId = isset($_GET['edit']) ? (int) $_GET['edit'] : null;
        $data = $taskController->dashboard((int) $_SESSION['user_id'], $editTaskId);
        $tasks = $data['tasks'];
        $taskToEdit = $data['taskToEdit'];
        require __DIR__ . '/views/pages/dashboard.php';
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
        setFlash('success', 'Sessao encerrada.');
        redirect('login');
        break;

    default:
        redirect(isAuth() ? 'welcome' : 'login');
}
