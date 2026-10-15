<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Операции',
    'title' => 'Коды маркировки операции',
    'sort' => 4,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->documentId = $documentId;
        $kkm->getOperationKm($kkm->documentId);

        return $kkm;
    },
];
