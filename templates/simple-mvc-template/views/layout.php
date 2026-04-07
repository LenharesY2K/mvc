<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'MVC Simples', ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #111827;
        }

        .container {
            max-width: 980px;
            margin: 0 auto;
            padding: 24px 16px 48px;
        }

        .navbar {
            background: #111827;
            color: #ffffff;
            padding: 16px 0;
        }

        .navbar-inner {
            max-width: 980px;
            margin: 0 auto;
            padding: 0 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .brand {
            font-weight: 700;
            text-decoration: none;
            color: #fbbf24;
        }

        .nav-links {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #e5e7eb;
            text-decoration: none;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .grid {
            display: grid;
            gap: 20px;
        }

        .grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 12px;
            margin-top: 20px;
        }

        .stat {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
        }

        .flash {
            margin-bottom: 16px;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid;
        }

        .flash-success {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .flash-error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .field {
            margin-bottom: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 700;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            font: inherit;
            box-sizing: border-box;
        }

        button,
        .button {
            display: inline-block;
            border: 0;
            border-radius: 10px;
            padding: 12px 16px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .button-primary {
            background: #111827;
            color: #ffffff;
        }

        .button-secondary {
            background: #e5e7eb;
            color: #111827;
        }

        .button-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .task-item {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 14px;
            background: #ffffff;
        }

        .task-header {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-done {
            background: #d1fae5;
            color: #065f46;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="navbar">
            <div class="navbar-inner">
                <a class="brand" href="index.php?route=dashboard">MVC Simples CRUD</a>
                <div class="nav-links">
                    <a href="index.php?route=dashboard">Dashboard</a>
                    <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuario', ENT_QUOTES, 'UTF-8') ?></span>
                    <a href="index.php?route=logout">Sair</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="container">
        <?php if (!empty($flash)): ?>
            <div class="flash <?= ($flash['type'] ?? 'success') === 'error' ? 'flash-error' : 'flash-success' ?>">
                <?= htmlspecialchars($flash['message'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </div>
</body>
</html>
