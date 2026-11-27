<?php
// preview.php — отримує дані з json.php через HTTP-запит (curl_exec або file_get_contents)
// і перетворює їх на HTML-таблицю.
require_once __DIR__ . '/includes/functions.php';

/** Повна адреса json.php на цьому ж сайті, напр. http://localhost/lab2/json.php */
function jsonUrl(): string
{
    $https  = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $dir    = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return $scheme . '://' . $_SERVER['HTTP_HOST'] . $dir . '/json.php';
}

/**
 * Завантажує вміст за адресою.
 * Спочатку через cURL (curl_exec), якщо його немає — через file_get_contents().
 * Повертає [тіло_відповіді, спосіб, помилка].
 */
function fetchUrl(string $url): array
{
    // Передаємо cookie перевірки хостингу (__test на InfinityFree) і User-Agent браузера,
    // щоб захисна система хостингу не відповіла сторінкою з aes.js замість JSON
    $cookie    = isset($_COOKIE['__test']) ? '__test=' . $_COOKIE['__test'] : '';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'PHP preview script';

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,     // повернути відповідь як рядок, а не вивести
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_USERAGENT      => $userAgent,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            CURLOPT_COOKIE         => $cookie,
        ]);
        $body  = curl_exec($ch);              // ← виконання HTTP-запиту
        $error = $body === false ? curl_error($ch) : null;
        $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($error === null && $code >= 400) {
            $error = "Сервер повернув код $code";
        }
        return [$body, 'curl_exec()', $error];
    }

    $context = stream_context_create(['http' => [
        'method'  => 'GET',
        'timeout' => 10,
        'header'  => "Accept: application/json\r\nUser-Agent: $userAgent\r\n" . ($cookie ? "Cookie: $cookie\r\n" : ''),
    ]]);
    $body = @file_get_contents($url, false, $context); // ← виконання HTTP-запиту
    return [$body, 'file_get_contents()', $body === false ? 'Не вдалося отримати дані (перевірте allow_url_fopen)' : null];
}

// ---------- Отримання і розбір даних ----------
$url = jsonUrl();
[$body, $method, $error] = fetchUrl($url);

$records = null;
if ($error === null) {
    $records = json_decode($body);           // JSON-код → масив об'єктів PHP
    if (!is_array($records)) {
        $error = (strpos((string)$body, 'aes.js') !== false)
            ? 'Хостинг повернув сторінку захисту (aes.js) замість JSON. Безкоштовний InfinityFree блокує серверні запити до сайту — перевірте preview.php локально в XAMPP.'
            : 'Отримані дані не є коректним JSON: ' . json_last_error_msg();
    }
}

$pageTitle = 'Перегляд відповідей (preview.php)';
$wide      = true;
include __DIR__ . '/templates/header.php';
?>

    <p class="admin-bar">
        Джерело даних: <a href="<?= e($url) ?>"><?= e($url) ?></a><br>
        Спосіб отримання: <strong><?= e($method) ?></strong>
    </p>

    <?php if ($error !== null): ?>
        <?php renderErrors([$error]); ?>
    <?php else: ?>
        <p>Отримано анкет: <strong><?= count($records) ?></strong></p>
        <?php renderSurveyTable($records); ?>
    <?php endif; ?>

<?php include __DIR__ . '/templates/footer.php'; ?>
