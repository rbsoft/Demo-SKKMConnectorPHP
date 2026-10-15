<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Проверка КМ через ЛМ ЧЗ',
    'sort' => 7,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->markingCodes = [];
        $kkm->markingCodes[] = 'MDEwNDY3MDU0MDE3NjA5OTIxNSdXOVVtHTkzZEdWeg==';
        $kkm->verifyMarkingLmcz();

        return $kkm;
    },
];
