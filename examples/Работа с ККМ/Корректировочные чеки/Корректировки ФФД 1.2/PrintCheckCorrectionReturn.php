<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Cashier;
use Skkm\Connector\Dto\CorrectionData;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Payments;
use Skkm\Connector\Dto\Positions\FiscalLine;
use Skkm\Connector\ServerKkm;
use Skkm\Connector\Dto\Enums\TaxRate;

return [
    'group' => 'Работа с ККМ|Корректировочные чеки|Корректировки ФФД 1.2',
    'title' => 'Коррекция возврата 1.2',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::CorrectionSaleReturn);
        $kkm->correctionType = CorrectionTypes::Самостоятельно;
        $kkm->correctionDescription = 'Коррекция возврата прихода';
        $kkm->correctionDate = date('Y-m-d');
        $pos1 = $kkm->addPosition(
            name: 'Товар по коррекции возврата',
            quantity: 1,
            sum: 100,
            tax: TaxRate::Vat20,
            signCalculationObject: SignCalculationObject::Goods,
            signMethodCalculation: SignMethodCalculation::FullPayment,
        );
        $pos1->price = 100;
        $kkm->cash = 100;
        $kkm->printCheckCorrection120();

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
