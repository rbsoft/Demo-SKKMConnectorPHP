<?php

declare(strict_types=1);

/**
 * Инициализация демо-приложения.
 *
 * Зависимости (коннектор, Guzzle, brick/math) и PSR-4 классов демо (Skkm\Demo\ -> src/)
 * подключаются через собственный автозагрузчик Composer. Коннектор привязан к демо
 * path-репозиторием (см. composer.json), поэтому после `composer install` он доступен
 * как обычный пакет rbsoft/skkm-connector. Примеры загружает Registry из папки examples/.
 */

$autoload = __DIR__ . '/vendor/autoload.php';

if (!is_file($autoload)) {
    http_response_code(500);
    exit("Не найден автозагрузчик Composer: {$autoload}\n"
        . "Выполни в папке демо `composer install` (коннектор подтянется из ../PHPConnector/skkm-php).");
}

require $autoload;
