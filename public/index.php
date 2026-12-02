<?php

declare(strict_types=1);

use RBSoftSkkm\SkkmConnector;
use Skkm\Demo\ConnectionSettings;
use Skkm\Demo\Job;
use Skkm\Demo\Registry;

require __DIR__ . '/../bootstrap.php';

if (isset($_GET['devices'])) {
    devices(requestJson());
}
if (isset($_GET['upload'])) {
    upload();
}
$registry = new Registry(__DIR__ . '/../examples');
if (isset($_GET['source'])) {
    $item = $registry->get((string) $_GET['source']) ?? respond(['error' => 'Пример не найден'], 404);
    respond(['source' => $item->source]);
}
if (isset($_GET['cancel'])) {
    Job::cancel((string) $_GET['cancel']);
    respond(['ok' => true]);
}
if (isset($_GET['result'])) {
    respond(Job::result((string) $_GET['result']) ?? ['pending' => true]);
}
if (isset($_GET['run'])) {
    run($registry, requestJson());
}

/** @param array<string,mixed> $data */
function respond(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/** @return array<string,mixed> */
function requestJson(): array
{
    $body = json_decode((string) file_get_contents('php://input'), true);

    return is_array($body) ? $body : [];
}

/**
 * Выполняет пример. В панель ОТВЕТ идёт только то, что напечатал пример.
 *
 * @param array<string,mixed> $body
 */
function run(Registry $registry, array $body): never
{
    $item = $registry->get((string) ($body['id'] ?? '')) ?? respond(['error' => 'Пример не найден'], 404);
    $settings = ConnectionSettings::fromRequest($body);
    $error = null;
    if (!$settings->tryRead($item, $error)) {
        respond(['status' => 'idle', 'statusText' => 'Проверьте подключение', 'response' => $error ?? '']);
    }

    $id = Job::start($body);
    if ($id === null) {
        respond(['status' => 'error', 'statusText' => 'Error', 'response' => 'Не удалось запустить пример.']);
    }
    respond(['job' => $id]);
}

/**
 * Список ККТ для поля «Имя ККТ» — отдельным коннектором.
 *
 * @param array<string,mixed> $body
 */
function devices(array $body): never
{
    // Отдельный коннектор — чтобы не мешать запросу, который сейчас выполняется.
    $kkm = new SkkmConnector();
    $kkm->Address = trim((string) ($body['address'] ?? ''));
    $kkm->Token = trim((string) ($body['token'] ?? ''));
    if ($kkm->Address === '') {
        respond(['devices' => [], 'error' => 'Укажите адрес сервера ККМ.']);
    }
    if (!$kkm->GetDeviceList()) {
        respond(['devices' => [], 'error' => "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}"]);
    }
    $names = array_values(array_filter(array_map(
        static fn ($device): string => (string) $device->DeviceName,
        $kkm->DeviceList,
    )));
    respond(['devices' => $names, 'error' => '']);
}

/** Картинка с диска пользователя: сохраняется во временный файл, путь уходит в поле «Картинка». */
function upload(): never
{
    $file = $_FILES['file'] ?? null;
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        respond(['error' => 'Не удалось прочитать файл.']);
    }
    $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['bmp', 'png'], true)) {
        respond(['error' => 'Нужна картинка BMP или PNG.']);
    }
    $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'skkm-demo';
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
        respond(['error' => 'Не удалось создать временный каталог.']);
    }
    $path = $dir . DIRECTORY_SEPARATOR . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file((string) $file['tmp_name'], $path)) {
        respond(['error' => 'Не удалось сохранить файл.']);
    }
    respond(['path' => $path]);
}

header('Cache-Control: no-store');
$treeJson = json_encode($registry->tree(), JSON_UNESCAPED_UNICODE);
?><!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Демо SkkmConnector</title>
<link rel="icon" href="/assets/skkmconnector-php.ico" sizes="any">
<link rel="icon" type="image/png" href="/assets/skkmconnector-php.png">
<link rel="apple-touch-icon" href="/assets/skkmconnector-php.png">
<link rel="stylesheet" href="/assets/app.css?v=18">
</head>
<body>
<div class="app">
  <!-- Левая колонка: о программе + подключение + коллекция -->
  <div class="left">
  <div class="about">
  <span class="section">О ПРОГРАММЕ</span>
  <a class="btn about-btn" href="/assets/SkkmConnector.pdf" target="_blank" rel="noopener" title="Открыть справку (PDF)" aria-label="Открыть справку (PDF)"><svg viewBox="0 0 24 24" width="8" height="8" aria-hidden="true"><path fill="currentColor" d="M11,15H13V17H11V15M11,7H13V13H11V7M12,2C6.47,2 2,6.5 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20Z"/></svg></a>
  </div>
  <aside class="side">
    <div class="conn">
      <div class="section">ПОДКЛЮЧЕНИЕ</div>
      <input id="address" placeholder="Адрес сервера, напр. localhost:4398" value="localhost:4398">
      <input id="token" placeholder="Токен (api_key)">
      <div class="combo" id="deviceCombo">
        <input id="device" placeholder="Имя ККТ" autocomplete="off" readonly title="Нажмите, чтобы получить список ККТ с сервера" value="Emu">
        <button id="deviceToggle" class="combo-toggle" type="button" tabindex="-1" aria-label="Список ККТ">▾</button>
        <div id="deviceMenu" class="combo-menu" hidden></div>
      </div>
      <div class="row" data-flag="cashier" hidden>
        <input id="cashier" class="grow" placeholder="Кассир, напр. Иванов А.И." value="Иванов А.И.">
        <input id="cashierVatin" class="vatin" placeholder="ИНН кассира" value="7722345678">
      </div>
      <input id="documentId" data-flag="documentId" placeholder="Id документа (DocId / taskId)" hidden>
      <div class="row opt-row" data-flag="period" hidden>
        <input id="from" class="grow" placeholder="С (необяз., дд.мм.гггг)" title="from — пусто: параметр не отправляется">
        <input id="to" class="date" placeholder="По (необяз., дд.мм.гггг)" title="to — пусто: параметр не отправляется">
      </div>
      <div class="row" data-flag="file" hidden>
        <input id="filePath" class="grow" placeholder="Картинка (BMP/PNG) или путь">
        <button id="browse" class="btn" type="button">Обзор…</button>
        <input id="fileInput" type="file" accept=".bmp,.png,image/bmp,image/png" hidden>
      </div>
      <input id="pool" data-flag="pool" placeholder="Имя пула (Pool)" hidden>
      <input id="checkNumber" data-flag="checkNumber" placeholder="Номер ФД (CheckNumber), напр. 1" hidden>
      <input id="cashAmount" data-flag="cashAmount" placeholder="Сумма (CashAmount), напр. 1000" hidden>
      <input id="guid" data-flag="guid" placeholder="Guid из проверки КМ (RequestKM)" hidden>
      <select id="confirmationType" data-flag="confirmationType" hidden>
        <option value="0">Включён в документ (Included)</option>
        <option value="1">Не включён в документ (NotIncluded)</option>
      </select>
      <textarea id="codes" data-flag="codes" placeholder="Коды маркировки (Codes) — несколько через запятую" hidden></textarea>
      <input id="shiftNumber" data-flag="shiftNumber" placeholder="Смена (необяз.), напр. 1" title="shift — пусто: параметр не отправляется" hidden>
      <select id="isProcessed" data-flag="isProcessed" title="isProcessed — «не задано»: параметр не отправляется" hidden>
        <option value="">Обработка: не задано</option>
        <option value="true">Обработка: успешные (true)</option>
        <option value="false">Обработка: неуспешные (false)</option>
      </select>
      <input id="markingCode" data-flag="markingCode" placeholder="Код маркировки в Base64 (MarkingCode)" hidden>
      <div class="row opt-row" hidden>
        <input id="markingQuantity" data-flag="markingQuantity" class="grow" placeholder="Количество (Quantity)" value="1" hidden>
        <select id="measureOfQuantity" data-flag="measureOfQuantity" class="grow" title="Мера количества (MeasureOfQuantity)" hidden>
          <option value="0">Штука (Piece)</option>
          <option value="10">Грамм (Gram)</option>
          <option value="11">Килограмм (Kilogram)</option>
          <option value="12">Тонна (Tonne)</option>
          <option value="20">Сантиметр (Centimeter)</option>
          <option value="21">Дециметр (Decimeter)</option>
          <option value="22">Метр (Meter)</option>
          <option value="30">Кв. сантиметр (SquareCentimeter)</option>
          <option value="31">Кв. дециметр (SquareDecimeter)</option>
          <option value="32">Кв. метр (SquareMeter)</option>
          <option value="40">Миллилитр (Milliliter)</option>
          <option value="41">Литр (Liter)</option>
          <option value="42">Куб. метр (CubicMeter)</option>
          <option value="50">Киловатт-час (KilowattHour)</option>
          <option value="51">Гигакалория (Gigacalorie)</option>
          <option value="70">Сутки (Day)</option>
          <option value="71">Час (Hour)</option>
          <option value="72">Минута (Minute)</option>
          <option value="73">Секунда (Second)</option>
          <option value="80">Килобайт (Kilobyte)</option>
          <option value="81">Мегабайт (Megabyte)</option>
          <option value="82">Гигабайт (Gigabyte)</option>
          <option value="83">Терабайт (Terabyte)</option>
          <option value="255">Иная единица (Other)</option>
        </select>
      </div>
      <div class="row opt-row" hidden>
        <input id="fractionalNumerator" data-flag="fractional" class="grow" placeholder="Числитель дроби" hidden>
        <input id="fractionalDenominator" data-flag="fractional" class="grow" placeholder="Знаменатель дроби" hidden>
      </div>
      <select id="plannedStatus" data-flag="plannedStatus" title="Планируемый статус (PlannedStatus)" hidden>
        <option value="1">Реализован (Sold)</option>
        <option value="2">Мерный товар в реализации (InSale)</option>
        <option value="3">Возвращён (Returned)</option>
        <option value="4">Часть товара возвращена (PartiallyReturned)</option>
        <option value="255">Статус не изменился (Unchanged)</option>
        <option value="0">Не задан (NotSpecified)</option>
      </select>
      <label class="check" data-flag="notSendToServer" hidden><input id="notSendToServer" type="checkbox"> Не отправлять в ОИСМ (NotSendToServer)</label>
      <label class="check" data-flag="waitForResult" hidden><input id="waitForResult" type="checkbox" checked> Ждать ответа ОИСМ (WaitForResult)</label>
      <div class="section" style="margin-top:8px">КОЛЛЕКЦИЯ</div>
    </div>
    <div id="tree" class="tree"></div>
  </aside>
  </div>
  <div id="sideSplitter" class="splitter" role="separator" aria-orientation="vertical" aria-label="Ширина боковой панели"></div>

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
          <button id="copy" class="btn icon-btn" type="button" title="Копировать" aria-label="Копировать">
            <svg class="i-copy" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M19,21H8V7H19M19,5H8A2,2 0 0,0 6,7V21A2,2 0 0,0 8,23H19A2,2 0 0,0 21,21V7A2,2 0 0,0 19,5M16,1H4A2,2 0 0,0 2,3V17H4V3H16V1Z"/></svg>
            <svg class="i-done" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M21,7L9,19L3.5,13.5L4.91,12.09L9,16.17L19.59,5.59L21,7Z"/></svg>
          </button>
        </div>
        <pre id="source" class="code"></pre>
      </section>
      <div id="paneSplitter" class="splitter" role="separator" aria-orientation="vertical" aria-label="Ширина запроса и ответа"></div>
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
<script src="/assets/app.js?v=16"></script>
</body>
</html>
