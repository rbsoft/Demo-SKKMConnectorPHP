<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;
use Skkm\Connector\Dto\Enums\CheckType;

return [
    'group' => 'Работа с ККМ|Операции',
    'title' => 'Последняя операция',
    'sort' => 0,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->paymentType = CheckType::Sale;
        $kkm->isProcessed = true;
        $kkm->getOperationLast();

        return $kkm;
    },
];
