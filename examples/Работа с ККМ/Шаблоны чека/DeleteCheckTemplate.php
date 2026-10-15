<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Шаблоны чека',
    'title' => 'Удаление шаблона чека',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->templateName = 'sale_template_01';
        $kkm->deleteCheckTemplate();

        return $kkm;
    },
];
