<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Отчеты',
    'title' => 'Отчёт расчётов',
    'sort' => 0,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->reportSettlement();

        if ($kkm->ok)
            echo (
                "Отчёт о состоянии расчётов сформирован.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Дата и время документа по часам ФН: {$kkm->fiscalDateTime}\n" .
                "Количество непереданных в ОФД документов: {$kkm->backlogDocumentsCounter}\n" .
                "Номер первого непереданного документа: {$kkm->backlogDocumentFirstNumber}\n" .
                "Дата и время первого непереданного документа: {$kkm->backlogDocumentFirstDateTime}\n" .
                "Критическая ошибка ФН: {$kkm->fnWarningsIsCriticalError}\n" .
                "Память ФН переполнена: {$kkm->fnWarningsIsMemoryOverflow}\n" .
                "Требуется срочная замена ФН: {$kkm->fnWarningsIsNeedReplacement}\n" .
                "Превышено время ожидания ОФД: {$kkm->fnWarningsIsOfdTimeout}\n" .
                "Исчерпан ресурс ФН: {$kkm->fnWarningsIsResourceExhausted}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
