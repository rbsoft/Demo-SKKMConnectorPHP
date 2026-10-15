<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Корректировочные чеки|Корректировки ФФД 1.2',
    'title' => 'Получение чека коррекции 1.2',
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->documentId = $documentId;
        $kkm->getCorrection120($documentId);

        if ($kkm->ok) {
            echo (
                "Чек коррекции 1.2 получен.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Фискальный признак документа: {$kkm->fiscalSign}\n" .
                "Номер фискального документа (ФД): {$kkm->checkDocNumber}\n" .
                "Номер ФД за смену: {$kkm->checkDocNumberInShift}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Сумма чека: {$kkm->checkSum}\n" .
                "Дата по часам ФН: {$kkm->checkFiscalDate}\n" .
                "Кассир: {$kkm->checkCashierName}, ИНН: {$kkm->checkCashierVatin}\n" .
                "СНО: {$kkm->checkTaxType->name}\n" .
                "Тип чека: {$kkm->checkTaskType->name}\n" .
                "Версия ФФД: {$kkm->checkFfdVersion}\n" .
                "--- Данные коррекции ---\n" .
                "Тип коррекции: {$kkm->correctionDataType->name}\n" .
                "Основание: {$kkm->correctionDataDescription}\n" .
                "Дата корректируемого расчёта: {$kkm->correctionDataDate}\n" .
                "Номер предписания: {$kkm->correctionDataNumber}\n" .
                "--- Реквизиты ---\n" .
                "Оплата наличными: {$kkm->paymentsCash}, безнал: {$kkm->paymentsElectronic}\n" .
                "Организация: {$kkm->organizationInfo}, ИНН: {$kkm->organizationVatin}\n" .
                "Регистрационный номер ККТ (РНМ): {$kkm->rnNumber}\n" .
                "Номер ФН: {$kkm->fnNumber}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "ОФД: {$kkm->ofdName}, ИНН ОФД: {$kkm->ofdVatin}\n" .
                "Устройство: {$kkm->deviceModel} (сер. {$kkm->deviceSerialNumber}, прошивка {$kkm->deviceFirmwareVersion}, ФФД {$kkm->deviceFfdVersion})\n");
            foreach ($kkm->checkItems as $item)
                echo ("  {$item->name}: кол-во={$item->quantity}, цена={$item->price}, сумма={$item->sum}, НДС={$item->taxValue}\n");
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
