<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Очередь',
    'title' => 'Удаление задания из очереди',
    'sort' => 3,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->queueTaskId = $documentId;
        $kkm->cancelQueueTask();

        return $kkm;
    },
];
