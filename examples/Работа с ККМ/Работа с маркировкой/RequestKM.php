<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;
use Skkm\Connector\Dto\Enums\MarkingPlannedStatus;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Проверка КМ',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->markingCode = 'MDEwNDYwNzAxMDM1MDI0NjIxNURzPkpSak5FIWpaIR05M2RHVno=';
        $kkm->plannedStatus = MarkingPlannedStatus::Sold;
        $kkm->markingQuantity = 1;
        $kkm->waitForResult = true;
        $kkm->requestKm();

        return $kkm;
    },
];
