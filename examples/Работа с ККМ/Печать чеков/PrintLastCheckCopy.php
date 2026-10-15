<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков',
    'title' => 'Копия последнего чека',
    'sort' => 3,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->printLastCheckCopy();

        if ($kkm->ok)
            echo (
                "Копия последнего чека напечатана.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
