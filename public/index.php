<?php

declare(strict_types=1);

use Skkm\Demo\Registry;

require __DIR__ . '/../bootstrap.php';

$registry = new Registry(__DIR__ . '/../examples');

// --- Эндпоинт: исходник примера (панель ЗАПРОС) ---
if (isset($_GET['source'])) {
    header('Content-Type: application/json; charset=utf-8');
    $item = $registry->get((string) $_GET['source']);
    if ($item === null) {
        http_response_code(404);
        echo json_encode(['error' => 'Пример не найден']);
        exit;
    }
    echo json_encode(['source' => $item->source], JSON_UNESCAPED_UNICODE);
    exit;
}

// --- Эндпоинт: выполнение примера (панель ОТВЕТ) ---
if (($_GET['run'] ?? '') !== '') {
    header('Content-Type: application/json; charset=utf-8');
    $body = json_decode((string) file_get_contents('php://input'), true);
    $body = is_array($body) ? $body : [];

    $item = $registry->get((string) ($body['id'] ?? ''));
    if ($item === null) {
        http_response_code(404);
        echo json_encode(['error' => 'Пример не найден']);
        exit;
    }

    $error = validateConnection($body, $item->needDocumentId);
    if ($error !== null) {
        echo json_encode(['status' => 'idle', 'statusText' => 'Проверьте подключение', 'response' => $error, 'kind' => 'text'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $kind = 'text';
    try {
        // Перехватываем вывод примера (echo) и показываем в панели ТОЛЬКО то,
        // что напечатал код примера — как Console.WriteLine в C#-сэмпле.
        // Если пример ничего не печатает — панель пустая (без авто-конверта).
        ob_start();
        try {
            $kkm = $registry->run($item, $body);
        } finally {
            $printed = rtrim((string) ob_get_clean());
        }

        $response = $printed;

        if ($kkm->errorCode === -3) {
            $status = 'idle';
            $statusText = 'Отменено';
        } else {
            $status = $kkm->ok ? 'ok' : 'error';
            $statusText = $kkm->ok ? 'OK' : 'Error';
        }
    } catch (\Throwable $e) {
        $response = $e->getMessage() . "\n\n" . $e->getFile() . ':' . $e->getLine();
        $status = 'error';
        $statusText = 'Error';
        $kind = 'text';
    }

    echo json_encode([
        'status' => $status,
        'statusText' => $statusText,
        'method' => $item->httpMethod(),
        'title' => $item->title,
        'response' => $response,
        'kind' => $kind,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Проверка полей подключения (порт ConnectionSettings.TryRead). Возвращает текст
 * ошибки или null.
 *
 * @param array<string,mixed> $c
 */
function validateConnection(array $c, bool $needDocumentId): ?string
{
    $address = trim((string) ($c['address'] ?? ''));
    if ($address === '') {
        return 'Укажите адрес сервера ККМ (host:port).';
    }
    $port = null;
    if (str_contains($address, ':') && !str_starts_with($address, '[')) {
        $port = (int) substr($address, strrpos($address, ':') + 1);
    }
    if ($port !== null && ($port < 1 || $port > 65535)) {
        return 'Некорректный порт в адресе сервера ККМ.';
    }
    if ($needDocumentId && trim((string) ($c['documentId'] ?? '')) === '') {
        return 'Укажите Id документа.';
    }
    foreach (['from' => 'с', 'to' => 'по'] as $key => $label) {
        $value = trim((string) ($c[$key] ?? ''));
        if ($value !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return "Укажите дату «{$label}» в формате yyyy-MM-dd.";
        }
    }
    $from = trim((string) ($c['from'] ?? ''));
    $to = trim((string) ($c['to'] ?? ''));
    if ($from !== '' && $to !== '' && $from > $to) {
        return 'Дата «с» позже даты «по».';
    }

    return null;
}

// --- Страница ---
$tree = $registry->tree();
$treeJson = json_encode($tree, JSON_UNESCAPED_UNICODE);
$hints = [
    'address' => 'localhost:4398', 'token' => 'api_key',
    'device' => 'Emu', 'cashier' => 'Иванов А.И.', 'cashierVatin' => '500100732259',
];
?><!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Демо SkkmConnector</title>
<link rel="stylesheet" href="/assets/app.css">
</head>
<body>
<div class="app">
  <!-- Левая панель -->
  <aside class="side">
    <div class="conn">
      <div class="section">ПОДКЛЮЧЕНИЕ</div>
      <input id="address" placeholder="Адрес сервера, напр. localhost:4398" value="<?= htmlspecialchars($hints['address']) ?>">
      <input id="token" placeholder="Токен (api_key)">
      <input id="device" placeholder="Имя ККМ, напр. Emu" value="<?= htmlspecialchars($hints['device']) ?>">
      <div class="row">
        <input id="cashier" class="grow" placeholder="Кассир, напр. Иванов А.И." value="<?= htmlspecialchars($hints['cashier']) ?>">
        <input id="cashierVatin" class="vatin" placeholder="ИНН кассира" value="<?= htmlspecialchars($hints['cashierVatin']) ?>">
      </div>
      <input id="documentId" placeholder="Id документа (DocId / taskId)">
      <div class="row">
        <input id="from" class="grow" placeholder="С (yyyy-MM-dd)">
        <input id="to" class="date" placeholder="По (yyyy-MM-dd)">
      </div>
      <div class="row">
        <input id="filePath" class="grow" placeholder="Картинка (BMP/PNG): путь к файлу">
        <button id="browse" class="btn" type="button">Обзор…</button>
        <input id="fileInput" type="file" accept=".bmp,.png" hidden>
      </div>
      <div class="section" style="margin-top:8px">КОЛЛЕКЦИЯ</div>
    </div>
    <div id="tree" class="tree"></div>
  </aside>

  <!-- Правая часть -->
  <main class="main">
    <div class="topbar">
      <span id="reqTitle" class="req-title">Выберите запрос</span>
      <span class="spacer"></span>
      <span id="status" class="status"></span>
      <button id="run" class="btn accent">Выполнить</button>
      <button id="cancel" class="btn" disabled>Отменить</button>
    </div>
    <div class="panes">
      <section class="pane">
        <div class="pane-head"><span class="section">ЗАПРОС</span>
          <button id="copy" class="btn ghost" title="Копировать">⧉</button>
        </div>
        <pre id="source" class="code"></pre>
      </section>
      <section class="pane">
        <div class="pane-head"><span class="section">ОТВЕТ</span></div>
        <pre id="response" class="code"></pre>
      </section>
    </div>
  </main>
</div>
<script>
window.__TREE__ = <?= $treeJson ?: '[]' ?>;
</script>
<script src="/assets/app.js"></script>
</body>
</html>
