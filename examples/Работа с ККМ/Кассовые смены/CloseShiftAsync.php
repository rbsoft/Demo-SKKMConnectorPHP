<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'Асинхронное закрытие смены',
    'sort' => 5,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->closeShiftAsync();

        if ($kkm->ok)
            echo ("Закрытие смены поставлено в очередь. Идентификатор документа (docId): {$kkm->documentId}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
