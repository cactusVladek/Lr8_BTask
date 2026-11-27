<?php
// json.php — виводить усі відповіді анкет у форматі JSON.
//   json.php               → JSON (масив, кожна анкета — окремий елемент)
//   json.php?format=table  → той самий JSON, перетворений json_decode() на об'єкти PHP і виведений HTML-таблицею
require_once __DIR__ . '/includes/functions.php';

// 1. Збираємо всі записи (з БД + старі JSON-файли з папки survey) в один масив
$records = getAllSurveyRecords($questions);

// 2. Перетворюємо масив на JSON-код
$json = json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// ---------- Режим JSON (за замовчуванням) ----------
if (($_GET['format'] ?? '') !== 'table') {
    header('Content-Type: application/json; charset=UTF-8');
    echo $json;
    exit;
}

// ---------- Режим HTML-таблиці ----------
// 3. json_decode(): JSON-код → масив об'єктів PHP (stdClass)
$objects = json_decode($json);

$pageTitle = 'Відповіді анкет (json.php → json_decode → таблиця)';
$wide      = true;
include __DIR__ . '/templates/header.php';
?>

    <p>Усього анкет: <strong><?= count($objects) ?></strong>.
       <a href="json.php">Переглянути як JSON</a></p>

    <?php renderSurveyTable($objects); ?>

<?php include __DIR__ . '/templates/footer.php'; ?>
