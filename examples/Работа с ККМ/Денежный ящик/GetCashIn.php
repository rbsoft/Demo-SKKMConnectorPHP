<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Денежный ящик',
    'title' => 'Внесение по id',
    'sort' => 5,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getCashIn($documentId);

        if ($kkm->ok)
            echo (
                "Документ внесения получен.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Дата создания: {$kkm->checkDate}\n" .
                "Тип документа: {$kkm->checkTaskType->name}\n" .
                "Сумма внесения: {$kkm->checkSum}\n" .
                "Остаток наличных: {$kkm->checkCashSum}\n" .
                "Номер денежного ящика: {$kkm->checkDrawerNumber}\n" .
                "Фискальный признак документа: {$kkm->fiscalSign}\n" .
                "Номер фискального документа (ФД): {$kkm->checkDocNumber}\n" .
                "Номер ФД за смену: {$kkm->checkDocNumberInShift}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Дата по часам ФН: {$kkm->checkFiscalDate}\n" .
                "Кассир: {$kkm->checkCashierName}, ИНН: {$kkm->checkCashierVatin}\n" .
                "Адрес расчётов: {$kkm->checkSaleAddress}\n" .
                "Место расчётов: {$kkm->checkSaleLocation}\n" .
                "Версия ФФД: {$kkm->checkFfdVersion}\n" .
                "Имя кассы: {$kkm->checkDeviceName}, пул: {$kkm->checkPoolId}, терминал: {$kkm->checkTerminalId}\n" .
                "Обработан успешно: {$kkm->checkIsProcessed}, код: {$kkm->checkResultCode} {$kkm->checkResultDescription}\n" .
                "Версия сервера ККМ: {$kkm->checkServerVersion}\n" .
                "Организация: {$kkm->organizationInfo}, ИНН: {$kkm->organizationVatin}\n" .
                "РНМ: {$kkm->rnNumber}, ФН: {$kkm->fnNumber}\n" .
                "ОФД: {$kkm->ofdName}, ИНН ОФД: {$kkm->ofdVatin}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "Устройство: {$kkm->deviceModel} (сер. {$kkm->deviceSerialNumber}, прошивка {$kkm->deviceFirmwareVersion}, ФФД {$kkm->deviceFfdVersion})");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
