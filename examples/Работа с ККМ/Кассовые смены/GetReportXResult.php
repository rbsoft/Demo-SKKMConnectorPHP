<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'Результат X-отчёта',
    'sort' => 10,
    'run' => function (
        SkkmConnector $kkm,
        string $documentId
    ): SkkmConnector {

        // Идентификатор документа X-отчёта
        $kkm->DocId = $documentId;
        if ($kkm->GetReportXResult())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
            echo "Тип документа (чека): {$kkm->TaskType?->name}\n";
            echo "Время на сервере ККМ: {$kkm->ServerTime->format('d.m.Y H:i:s')}\n";
            echo "Дата и время документа по часам ФН: {$kkm->FiscalDatetime->format('d.m.Y H:i:s')}\n";
            echo "Номер смены: {$kkm->ShiftNumber}\n";
            echo "Номер чека: {$kkm->CheckNumber}\n";
            echo "Номер чека за смену: {$kkm->CheckNumberInShift}\n";
            echo "Серийный номер фискального накопителя: {$kkm->FnSerialNumber}\n";
            echo "Версия ФФД документа: {$kkm->FnFFDVersion}\n";
            echo "Адрес проведения расчётов: {$kkm->FnSaleAddress}\n";
            echo "Место проведения расчётов: {$kkm->FnSaleLocation}\n";
            echo "Организация: {$kkm->OrganizationInfo}\n";
            echo "ИНН организации: {$kkm->FnVatin}\n";
            echo "Регистрационный номер ККТ: {$kkm->RnNumber}\n";
            echo "Адрес сайта уполномоченного органа (ФНС) в сети «Интернет»: {$kkm->FnFnsUrl}\n";
            echo "Наименование провайдера ОФД: {$kkm->FnOfdName}\n";
            echo "ИНН провайдера ОФД: {$kkm->FnOfdVatin}\n";
            echo "ФИО кассира: {$kkm->CashierName}\n";
            echo "Имя устройства: {$kkm->DeviceName}\n";
            echo "Идентификатор рабочего места (терминала): {$kkm->TerminalId}\n";
            echo "Идентификатор пула: {$kkm->PoolId}\n";
            echo "Код результата: {$kkm->ResultCode}\n";
            echo "Описание результата: {$kkm->ResultDescription}\n";
            echo "Признак успешного завершения операции: " . ($kkm->IsProcessed ? 'True' : 'False') . "\n";
            echo "Версия Сервера ККМ: {$kkm->ServerVersion}\n";
            echo "Название модели ККТ: {$kkm->DeviceModel}\n";
            echo "Заводской номер ККТ: {$kkm->DeviceSerialNumber}\n";
            echo "Версия прошивки: {$kkm->DeviceFirmwareVersion}\n";
            echo "Версия конфигурации прошивки устройства: {$kkm->DeviceConfigurationVersion}\n";
            echo "Версия ФФД ККТ: {$kkm->DeviceFfdVersion}\n";
            echo "Версия ФФД ФН: {$kkm->DeviceFnFfdVersion}\n";
            echo "Тип устройства: {$kkm->DeviceClass?->name}\n";
            echo "Часовая зона ККТ: {$kkm->DeviceTimeZone?->name}\n";
            echo "Фискальный режим: " . ($kkm->DeviceIsFiscal ? 'True' : 'False') . "\n";
            echo "Ширина строки чека (в символах): {$kkm->DeviceLineLength}\n";
            echo "Ширина строки чека (в пикселях): {$kkm->DeviceLineLengthPixels}\n";
            echo "Состояние смены: {$kkm->ShiftState?->name}\n";
            echo "Количество кассовых чеков за смену: {$kkm->NumberOfChecks}\n";
            echo "Количество общее ФД за смену: {$kkm->NumberOfDocuments}\n";
            echo "Срок действия ключей фискального признака в днях: {$kkm->ResourcesFn}\n";
            echo "Номер последнего фискального документа: {$kkm->LastCheckNumber}\n";
            echo "Номер последнего чека за смену: {$kkm->ShiftClosingCheckNumber}\n";
            echo "Дата и время формирования фискального документа: {$kkm->DateTime?->format('d.m.Y H:i:s')}\n";
            echo "Остаток наличных денежных средств в денежном ящике: {$kkm->CashBalance}\n";
            echo "Срок действия ФН: {$kkm->FnValidityDate}\n";
            echo "Количество чеков и чеков коррекции со всеми признаками расчётов: {$kkm->DocumentsCounter}\n";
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
