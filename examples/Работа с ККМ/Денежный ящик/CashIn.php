<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Денежный ящик',
    'title' => 'Внесение',
    'sort' => 2,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->cashAmount = 1000;
        $kkm->cashIn();

        if ($kkm->ok)
            echo (
                "Внесение выполнено.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Номер фискального документа (ФД): {$kkm->checkDocNumber}\n" .
                "Номер ФД за смену: {$kkm->checkDocNumberInShift}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Сумма внесения: {$kkm->checkSum}\n" .
                "Остаток наличных: {$kkm->checkCashSum}\n" .
                "Дата по часам ФН: {$kkm->checkFiscalDate}\n" .
                "Кассир: {$kkm->checkCashierName}, ИНН: {$kkm->checkCashierVatin}\n" .
                "Организация: {$kkm->organizationInfo}, ИНН: {$kkm->organizationVatin}\n" .
                "РНМ: {$kkm->rnNumber}, ФН: {$kkm->fnNumber}\n" .
                "ОФД: {$kkm->ofdName}, ФНС: {$kkm->fnsUrl}\n" .
                "Модель ККТ: {$kkm->deviceModel}, серийный: {$kkm->deviceSerialNumber}, прошивка: {$kkm->deviceFirmwareVersion}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
