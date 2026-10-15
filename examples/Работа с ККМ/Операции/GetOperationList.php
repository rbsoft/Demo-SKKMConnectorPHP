<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Операции',
    'title' => 'Список операций',
    'sort' => 6,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->shiftsFrom = $fromDate;
        $kkm->shiftsTo = $toDate;
        $kkm->getOperationList();

        return $kkm;
    },
];
