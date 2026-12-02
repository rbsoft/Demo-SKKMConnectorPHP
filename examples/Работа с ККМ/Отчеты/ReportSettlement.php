<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Отчеты',
    'title' => 'Отчёт расчётов',
    'sort' => 0,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        string $cashierName,
        string $cashierVatin
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // ФИО кассира :
        $kkm->CashierName = $cashierName;
        // ИНН кассира:
        $kkm->CashierVatin = $cashierVatin;
        // ReportSettlement — формирует отчёт о текущем состоянии расчётов
        if ($kkm->ReportSettlement())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
            echo "Время на сервере ККМ: {$kkm->ServerTime->format('d.m.Y H:i:s')}\n";
            echo "Адрес сайта уполномоченного органа(ФНС) в сети «Интернет»: {$kkm->FnFnsUrl}\n";
            echo "Серийный номер фискального накопителя: {$kkm->FnSerialNumber}\n";
            echo "Регистрационный номер ККТ: {$kkm->RnNumber}\n";
            echo "Дата и время документа по часам ФН: {$kkm->FiscalDatetime->format('d.m.Y H:i:s')}\n";
            echo "Номер смены: {$kkm->ShiftNumber}\n";
            echo "Количество кассовых чеков за смену: {$kkm->NumberOfChecks}\n";
            echo "Количество общее ФД за смену: {$kkm->NumberOfDocuments}\n";
            echo "Срок действия ключей фискального признака в днях: {$kkm->ResourcesFn}\n";
            echo "Номер последнего фискального документа: {$kkm->CheckNumber}\n";
            echo "Номер последнего чека за смену: {$kkm->ShiftClosingCheckNumber}\n";
            echo "Дата и время формирования фискального документа: {$kkm->DateTime?->format('d.m.Y H:i:s')}\n";
            echo "Состояние смены: {$kkm->ShiftState?->name}\n";
            echo "Остаток наличных денежных средств в денежном ящике: {$kkm->CashBalance}\n";
            echo "Срок действия ФН: {$kkm->FnValidityDate}\n";
            echo "Количество непереданных документов: {$kkm->BacklogDocumentsCounter}\n";
            echo "Номер первого непереданного документа: {$kkm->BacklogDocumentFirstNumber}\n";
            echo "Дата и время первого из непереданных документов: {$kkm->BacklogDocumentFirstDateTime?->format('d.m.Y H:i:s')}\n";
            echo "Критическая ошибка ФН: " . ($kkm->FnWarningsIsCriticalError ? 'True' : 'False') . "\n";
            echo "Память ФН переполнена: " . ($kkm->FnWarningsIsMemoryOverflow ? 'True' : 'False') . "\n";
            echo "Требуется срочная замена ФН: " . ($kkm->FnWarningsIsNeedReplacement ? 'True' : 'False') . "\n";
            echo "Превышено время ожидания ответа от ОФД: " . ($kkm->FnWarningsIsOfdTimeout ? 'True' : 'False') . "\n";
            echo "Исчерпан ресурс ФН: " . ($kkm->FnWarningsIsResourceExhausted ? 'True' : 'False') . "\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
