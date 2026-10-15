<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Очередь',
    'title' => 'Актуальный статус задачи',
    'sort' => 1,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->queueTaskId = $documentId;
        $kkm->getQueueTask($kkm->queueTaskId);

        return $kkm;
    },
];
