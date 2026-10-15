<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Статус смены',
    'sort' => 8,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getShiftStatus();

        if ($kkm->ok)
            echo (
                "Статус смены получен.\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Номер последнего ФД: {$kkm->checkNumber}\n" .
                "Состояние смены: {$kkm->shiftStatusShiftState?->name}\n" .
                "Непереданных в ОФД: {$kkm->backlogDocumentsCounter}\n" .
                "Номер первого непереданного: {$kkm->backlogDocumentFirstNumber}\n" .
                "Дата первого непереданного: {$kkm->backlogDocumentFirstDateTime}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
