<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Денежный ящик',
    'title' => 'Открыть ящик',
    'sort' => 0,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->openCashdrawer();

        if ($kkm->ok)
            echo (
                "Денежный ящик открыт.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Номер денежного ящика: {$kkm->checkDrawerNumber}\n" .
                "Номер фискального документа (ФД): {$kkm->checkDocNumber}\n" .
                "Номер ФД за смену: {$kkm->checkDocNumberInShift}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Дата по часам ФН: {$kkm->checkFiscalDate}\n" .
                "Кассир: {$kkm->checkCashierName}, ИНН: {$kkm->checkCashierVatin}\n" .
                "Адрес расчётов: {$kkm->checkSaleAddress}\n" .
                "Место расчётов: {$kkm->checkSaleLocation}\n" .
                "Тип документа: {$kkm->checkTaskType->name}\n" .
                "Имя кассы: {$kkm->checkDeviceName}\n" .
                "Обработан успешно: {$kkm->checkIsProcessed}\n" .
                "Версия сервера ККМ: {$kkm->checkServerVersion}\n" .
                "Версия ФФД: {$kkm->checkFfdVersion}\n" .
                "Организация: {$kkm->organizationInfo}, ИНН: {$kkm->organizationVatin}\n" .
                "Регистрационный номер ККТ (РНМ): {$kkm->rnNumber}\n" .
                "Номер ФН: {$kkm->fnNumber}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "ОФД: {$kkm->ofdName}, ИНН ОФД: {$kkm->ofdVatin}\n" .
                "Устройство: {$kkm->deviceModel} (сер. {$kkm->deviceSerialNumber}, прошивка {$kkm->deviceFirmwareVersion}, " .
                "ФФД {$kkm->deviceFfdVersion}, ФФД ФН {$kkm->fnFfdVersion}, тип {$kkm->deviceClass?->name})\n" .
                "Фискальный режим: {$kkm->isFiscal}\n" .
                "Ширина чековой ленты: {$kkm->lineLength} симв. / {$kkm->lineLengthPixels} пикс.");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
