<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'X-отчёт',
    'sort' => 8,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->reportX();

        if ($kkm->ok)
            echo (
                "X-отчёт сформирован.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Дата и время документа по часам ФН: {$kkm->fiscalDateTime}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Номер фискального документа (ФД): {$kkm->checkNumber}\n" .
                "Состояние смены: {$kkm->currentShiftState?->name}\n" .
                "Количество документов за смену: {$kkm->shiftDocumentsCount}\n" .
                "Остаток наличных: {$kkm->cashBalance}\n" .
                "Остаток ресурса ФН (дней): {$kkm->fnDaysResources}\n" .
                "Непереданных в ОФД документов: {$kkm->backlogDocumentsCounter}\n" .
                "Первый непереданный: №{$kkm->backlogDocumentFirstNumber} от {$kkm->backlogDocumentFirstDateTime}\n" .
                "Критическая ошибка ФН: {$kkm->fnWarningsIsCriticalError}\n" .
                "Память ФН переполнена: {$kkm->fnWarningsIsMemoryOverflow}\n" .
                "Требуется срочная замена ФН: {$kkm->fnWarningsIsNeedReplacement}\n" .
                "Превышено время ожидания ОФД: {$kkm->fnWarningsIsOfdTimeout}\n" .
                "Исчерпан ресурс ФН: {$kkm->fnWarningsIsResourceExhausted}\n" .
                "--- Реквизиты ---\n" .
                "Организация: {$kkm->organizationInfo}, ИНН: {$kkm->organizationVatin}\n" .
                "Номер ФН: {$kkm->fnNumber}\n" .
                "Регистрационный номер ККТ (РНМ): {$kkm->rnNumber}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "ОФД: {$kkm->ofdName}, ИНН ОФД: {$kkm->ofdVatin}\n" .
                "Адрес расчётов: {$kkm->checkSaleAddress}\n");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
