<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Опитування') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container<?= !empty($wide) ? ' wide' : '' ?>">
    <nav>
        <a href="survey.php">Анкета</a>
        <a href="admin.php">Адмін-панель</a>
        <a href="json.php">JSON</a>
        <a href="preview.php">Перегляд (preview)</a>
    </nav>
    <h1><?= e($pageTitle ?? 'Опитування') ?></h1>
