<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Cashier;
use Skkm\Connector\Dto\Correction105Taxes;
use Skkm\Connector\Dto\CorrectionData;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Payments;
use Skkm\Connector\Dto\Positions\FiscalLine;
use Skkm\Connector\ServerKkm;
use Skkm\Connector\Dto\Enums\TaxRate;

return [
    'group' => 'Работа с ККМ|Корректировочные чеки|Корректировки ФФД 1.0.5',
    'title' => 'Печать чека коррекции 1.0.5',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::CorrectionSale);
        $kkm->correctionType = CorrectionTypes::Самостоятельно;
        $kkm->correctionDescription = 'Основание коррекции';
        $kkm->correctionDate = date('Y-m-d');
        $kkm->correctionSumTax20 = '16.67';
        $pos1 = $kkm->addPosition(
            name: 'Товар по коррекции 1.05',
            quantity: 1,
            sum: 100,
            tax: TaxRate::Vat20,
        );
        $pos1->price = 100;
        $pos1->taxSum = '16.67';
        $kkm->cash = 100;
        $kkm->printCheckCorrection105();

        if ($kkm->ok)
            echo (
                "Чек коррекции пробит.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Фискальный признак документа: {$kkm->fiscalSign}\n" .
                "Номер фискального документа (ФД): {$kkm->checkNumber}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Номер ФН: {$kkm->fnNumber}\n" .
                "Регистрационный номер ККТ (РНМ): {$kkm->rnNumber}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "Дата и время документа по часам ФН: {$kkm->fiscalDateTime}\n" .
                "Время ККТ: {$kkm->deviceDateTime}\n" .
                "Время на сервере ККМ: {$kkm->serverDateTime}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
