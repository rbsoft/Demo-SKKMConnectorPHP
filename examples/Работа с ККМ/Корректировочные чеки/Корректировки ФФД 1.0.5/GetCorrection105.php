<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Корректировочные чеки|Корректировки ФФД 1.0.5',
    'title' => 'Получение чека коррекции 1.0.5',
    'run' => function (
        SkkmConnector $kkm,
        string $documentId
    ): SkkmConnector {

        // DocId чека коррекции:
        // Идентификатор документа (DocId)
        $kkm->DocId = $documentId;
        // GetCorrection105 — запрашивает данные чека коррекции ФФД 1.0.5 по DocId.
        if ($kkm->GetCorrection105())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
            echo "Тип документа (чека): {$kkm->TaskType?->name}\n";
            echo "Время на сервере ККМ: {$kkm->ServerTime->format('d.m.Y H:i:s')}\n";
            echo "Дата и время документа по часам ФН: {$kkm->FiscalDatetime->format('d.m.Y H:i:s')}\n";
            echo "Номер смены: {$kkm->ShiftNumber}\n";
            echo "Номер чека: {$kkm->CheckNumber}\n";
            echo "Номер чека за смену: {$kkm->CheckNumberInShift}\n";
            echo "Фискальный признак чека: {$kkm->FiscalSign}\n";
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
            echo "ИНН кассира: {$kkm->CashierVatin}\n";
            echo "Имя устройства: {$kkm->DeviceName}\n";
            echo "Идентификатор рабочего места (терминала): {$kkm->TerminalId}\n";
            echo "Идентификатор пула: {$kkm->PoolId}\n";
            echo "Код результата: {$kkm->ResultCode}\n";
            echo "Описание результата: {$kkm->ResultDescription}\n";
            echo "Признак успешного завершения операции: " . ($kkm->IsProcessed ? 'True' : 'False') . "\n";
            echo "Версия Сервера ККМ: {$kkm->ServerVersion}\n";
            echo "Признак электронного чека (без печати на бумаге): " . ($kkm->IsElectronically ? 'True' : 'False') . "\n";
            echo "Система налогообложения: {$kkm->TaxVariant->name}\n";
            echo "Сумма оплаты наличными: {$kkm->Cash}\n";
            echo "Сумма оплаты безналичными: {$kkm->ElectronicPayment}\n";
            echo "Сумма оплаты авансом: {$kkm->AdvancePayment}\n";
            echo "Сумма оплаты в кредит: {$kkm->Credit}\n";
            echo "Сумма оплаты встречным предоставлением: {$kkm->CashProvision}\n";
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
            echo "Тип корректировки: {$kkm->CorrectionDataType?->name}\n";
            echo "Описание (основание) коррекции: {$kkm->CorrectionDataDescription}\n";
            echo "Дата совершения корректируемого расчёта: {$kkm->CorrectionDataDate?->format('d.m.Y H:i:s')}\n";
            echo "Номер предписания налогового органа: {$kkm->CorrectionDataNumber}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
