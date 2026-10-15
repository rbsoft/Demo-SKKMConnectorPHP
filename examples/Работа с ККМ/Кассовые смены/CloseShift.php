<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'Закрыть смену',
    'sort' => 4,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->closeShift();

        if ($kkm->ok)
            echo (
                "Смена закрыта (Z-отчёт).\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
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
                "Номер ФН: {$kkm->fnNumber}\n" .
                "Регистрационный номер ККТ (РНМ): {$kkm->rnNumber}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "Дата и время документа по часам ФН: {$kkm->fiscalDateTime}\n" .
                "Срок действия ФН: {$kkm->fnValidityDate}\n" .
                "Остаток ресурса ФН в днях: {$kkm->fnDaysResources}\n" .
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
