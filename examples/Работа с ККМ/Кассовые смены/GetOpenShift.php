<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'Результат открытия смены',
    'sort' => 1,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getOpenShift($documentId);

        if ($kkm->ok)
            echo (
                "Документ открытия смены получен.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Фискальный признак документа: {$kkm->fiscalSign}\n" .
                "Номер фискального документа (ФД): {$kkm->checkDocNumber}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Дата по часам ФН: {$kkm->checkFiscalDate}\n" .
                "Номер ФД за смену: {$kkm->checkDocNumberInShift}\n" .
                "Состояние смены: {$kkm->currentShiftState?->name}\n" .
                "Кассир: {$kkm->checkCashierName}, ИНН: {$kkm->checkCashierVatin}\n" .
                "СНО: {$kkm->checkTaxType->name}\n" .
                "Версия ФФД: {$kkm->checkFfdVersion}\n" .
                "Адрес расчётов: {$kkm->checkSaleAddress}\n" .
                "Место расчётов: {$kkm->checkSaleLocation}\n" .
                "Организация: {$kkm->organizationInfo}, ИНН: {$kkm->organizationVatin}\n" .
                "Регистрационный номер ККТ (РНМ): {$kkm->rnNumber}\n" .
                "Номер ФН: {$kkm->fnNumber}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "ОФД: {$kkm->ofdName}, ИНН ОФД: {$kkm->ofdVatin}\n" .
                "--- Статус обмена с ОФД ---\n" .
                "Соединение с ОФД установлено: {$kkm->ofdStatusIsConnectedOFD}\n" .
                "Обмен завершён: {$kkm->ofdStatusIsCompleted}\n" .
                "Есть документы для отправки: {$kkm->ofdStatusIsExistDocsToSend}\n" .
                "Непереданных документов: {$kkm->ofdStatusDocumentsCount}\n" .
                "Первый непереданный: №{$kkm->ofdStatusFirstDocumentNumber} от {$kkm->ofdStatusFirstDocumentDate}\n" .
                "Устройство: {$kkm->deviceModel} (сер. {$kkm->deviceSerialNumber}, прошивка {$kkm->deviceFirmwareVersion}, ФФД {$kkm->deviceFfdVersion})");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
