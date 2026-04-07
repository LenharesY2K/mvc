<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/mvc/public/css/main.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="/mvc/public/images/favicon.ico" type="image/x-icon">
    <title><?= $title ?? 'Gerenciador de tarefas' ?></title>
</head>

<body class="bg-zinc-950 text-white">
    <main>
        <?= $content ?>
    </main>

    <script type="module" src="<?= '/mvc/public/js/main.js' ?>"></script>
</body>

</html>
