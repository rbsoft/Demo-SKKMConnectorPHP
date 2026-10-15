<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Служебные',
    'title' => 'Статус задания',
    'sort' => 2,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getTaskStatus($documentId);

        if ($kkm->ok)
            echo (
                "Статус задания получен.\n" .
                "docId: {$kkm->taskStatusDocId}\n" .
                "Имя кассы: {$kkm->taskStatusDeviceName}\n" .
                "Статус отправки: {$kkm->taskStatusSentToPrint->name}\n" .
                "Позиция в очереди: {$kkm->taskStatusNumberInQueue}\n" .
                "Размер очереди: {$kkm->taskStatusQueueSize}\n" .
                "Номер смены: {$kkm->taskStatusShiftNumber}\n" .
                "Номер ФД: {$kkm->taskStatusDocNumber}\n" .
                "Тип задания: {$kkm->taskStatusTaskType->name}\n" .
                "Фискальный признак: {$kkm->taskStatusFiscalSign}\n" .
                "Код результата: {$kkm->taskStatusResultCode}, {$kkm->taskStatusResultDescription}\n" .
                "Дата постановки: {$kkm->taskStatusDate}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
