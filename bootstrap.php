<?php

declare(strict_types=1);

$autoload = __DIR__ . '/vendor/autoload.php';

if (!is_file($autoload)) {
    http_response_code(500);
    exit("Не найден автозагрузчик Composer: {$autoload}\n"
        . "Выполни в папке демо `composer install` (коннектор подтянется из ../../PHPConnector/skkm-php).");
}

require $autoload;
