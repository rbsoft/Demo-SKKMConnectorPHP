<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Очередь',
    'title' => 'История обработки задания',
    'sort' => 2,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->queueTaskId = $documentId;
        $kkm->getQueueTaskHistory($kkm->queueTaskId);

        return $kkm;
    },
];
