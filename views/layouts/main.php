<!DOCTYPE html>
<html>

<head>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/mvc/public/css/main.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Barlow:wght@400;500&display=swap" rel="stylesheet">
    <link rel="icon" href="/mvc/public/images/favicon.ico" type="image/x-icon">
    <title><?= $title ?? 'Aula Galvani Prime' ?></title>
</head>

<body>

    <main>
        <?= $content ?>
    </main>

    <script type="module" src="<?= '/mvc/public/js/main.js' ?>"></script>

</body>

</html>