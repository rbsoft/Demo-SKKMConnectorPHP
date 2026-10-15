<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\ElectronicPaymentMethod;
use Skkm\Connector\Dto\Enums\MeasureOfQuantity;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Все способы электронной оплаты (0-6)',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $kkm->addElectronicPayment(amount: 10, paymentMethod: ElectronicPaymentMethod::FullPrepayment, identifiers: "M=0", additionalInformation: "Способ 0");
        $kkm->addElectronicPayment(amount: 10, paymentMethod: ElectronicPaymentMethod::PartialPrepayment, identifiers: "M=1", additionalInformation: "Способ 1");
        $kkm->addElectronicPayment(amount: 10, paymentMethod: ElectronicPaymentMethod::Advance, identifiers: "M=2", additionalInformation: "Способ 2");
        $kkm->addElectronicPayment(amount: 10, paymentMethod: ElectronicPaymentMethod::FullPayment, identifiers: "M=3", additionalInformation: "Способ 3");
        $kkm->addElectronicPayment(amount: 10, paymentMethod: ElectronicPaymentMethod::PartialPaymentAndCredit, identifiers: "M=4", additionalInformation: "Способ 4");
        $kkm->addElectronicPayment(amount: 10, paymentMethod: ElectronicPaymentMethod::CreditTransfer, identifiers: "M=5", additionalInformation: "Способ 5");
        $kkm->addElectronicPayment(amount: 10, paymentMethod: ElectronicPaymentMethod::CreditPayment, identifiers: "M=6", additionalInformation: "Способ 6");

        $line1 = $kkm->addPosition("Вода 1л.", 1, 70.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 70;
        $line1->taxSum = 0;
        $line1->measureOfQuantity = MeasureOfQuantity::Piece;
        $kkm->electronicPayment = 70;
        $kkm->printCheck();

        if ($kkm->ok)
            echo (
                "Чек пробит.\n" .
                "Время на сервере ККМ: {$kkm->serverDateTime}\n" .
                "Имя устройства: {$kkm->deviceName}\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Фискальный признак документа: {$kkm->fiscalSign}\n" .
                "Номер фискального документа (ФД): {$kkm->checkNumber}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Номер ФН: {$kkm->fnNumber}\n" .
                "Регистрационный номер ККТ (РНМ): {$kkm->rnNumber}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "Дата и время документа по часам ФН: {$kkm->fiscalDateTime}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
