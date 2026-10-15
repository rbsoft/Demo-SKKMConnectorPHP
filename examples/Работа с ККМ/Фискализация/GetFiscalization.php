<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Фискализация',
    'title' => 'Результат фискализации',
    'sort' => 2,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->documentId = $documentId;
        $kkm->getFiscalization($kkm->documentId);

        return $kkm;
    },
];
