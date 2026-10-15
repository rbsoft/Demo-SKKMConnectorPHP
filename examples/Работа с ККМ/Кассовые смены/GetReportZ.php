<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'Результат закрытия смены',
    'sort' => 6,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getReportZ($documentId);

        if ($kkm->ok)
            echo (
                "Z-отчёт получен.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Фискальный признак документа: {$kkm->fiscalSign}\n" .
                "Номер фискального документа (ФД): {$kkm->checkDocNumber}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Дата по часам ФН: {$kkm->checkFiscalDate}\n" .
                "Непереданных в ОФД: {$kkm->backlogDocumentsCounter}\n" .
                "Количество чеков за смену: {$kkm->checkNumberInShift}\n" .
                "Количество ФД за смену: {$kkm->shiftDocumentsCount}\n" .
                "Номер последнего чека за смену: {$kkm->shiftClosingCheckNumber}\n" .
                "Остаток наличных: {$kkm->cashBalance}\n" .
                "--- Необнуляемые итоги (OverallTotals) ---\n" .
                "Загружены из ФН: {$kkm->overallIsDataLoaded}\n" .
                "Остаток в ящике: {$kkm->overallCashDrawerSum} (операций: {$kkm->overallCashDrawerCount})\n" .
                "Приход всего: {$kkm->overallSalesSum} (чеков: {$kkm->overallSalesCount})\n" .
                "Возврат прихода всего: {$kkm->overallSalesReturnSum} (чеков: {$kkm->overallSalesReturnCount})\n" .
                "Расход всего: {$kkm->overallPurchasesSum} (чеков: {$kkm->overallPurchasesCount})\n" .
                "Возврат расхода всего: {$kkm->overallPurchasesReturnSum} (чеков: {$kkm->overallPurchasesReturnCount})\n" .
                "Коррекции всего: {$kkm->overallCorrectionSum} (кол-во: {$kkm->overallCorrectionsNumber})\n" .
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
                "Устройство: {$kkm->deviceModel} (сер. {$kkm->deviceSerialNumber}, прошивка {$kkm->deviceFirmwareVersion}, ФФД {$kkm->deviceFfdVersion})");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
