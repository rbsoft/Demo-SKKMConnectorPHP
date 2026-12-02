<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки',
    'title' => 'Получение нефискального документа',
    'sort' => 3,
    'run' => function (
        SkkmConnector $kkm,
        string $documentId
    ): SkkmConnector {

        // DocId слипа:
        // Идентификатор документа (DocId)
        $kkm->DocId = $documentId;
        // GetSlip — запрашивает у Сервера ККМ нефискальный документ (слип) по DocId.
        if ($kkm->GetSlip())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
            echo "Тип документа (чека): {$kkm->TaskType?->name}\n";
            echo "Время на сервере ККМ: {$kkm->ServerTime->format('d.m.Y H:i:s')}\n";
            echo "Дата и время документа по часам ФН: {$kkm->FiscalDatetime->format('d.m.Y H:i:s')}\n";
            echo "Номер смены: {$kkm->ShiftNumber}\n";
            echo "Номер чека: {$kkm->CheckNumber}\n";
            echo "Номер чека за смену: {$kkm->CheckNumberInShift}\n";
            // Фискальный накопитель, адрес и место расчётов, организация, ОФД:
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
            // Кассир, устройство, рабочее место и результат обработки задания на Сервере ККМ:
            echo "ФИО кассира: {$kkm->CashierName}\n";
            echo "Имя устройства: {$kkm->DeviceName}\n";
            echo "Идентификатор рабочего места (терминала): {$kkm->TerminalId}\n";
            echo "Идентификатор пула: {$kkm->PoolId}\n";
            echo "Код результата: {$kkm->ResultCode}\n";
            echo "Описание результата: {$kkm->ResultDescription}\n";
            echo "Признак успешного завершения операции: " . ($kkm->IsProcessed ? 'True' : 'False') . "\n";
            echo "Версия Сервера ККМ: {$kkm->ServerVersion}\n";
            // Сведения о ККТ: модель, номера, версии прошивки и ФФД, тип устройства, часовая зона, фискальный режим, ширина строки:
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
        }
        // Ошибка: ErrorCode — код ошибки, ErrorDescription — её описание.
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
