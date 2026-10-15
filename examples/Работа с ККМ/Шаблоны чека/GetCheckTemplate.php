<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Шаблоны чека',
    'title' => 'Получение шаблона чека',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->templateName = 'piot_test_classic_5.1';
        $kkm->getCheckTemplate($kkm->templateName);

        return $kkm;
    },
];
