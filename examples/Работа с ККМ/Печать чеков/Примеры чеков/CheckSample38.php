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
    'title' => 'Сведения об оплате безналичными',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $kkm->addElectronicPayment(amount: 60, paymentMethod: ElectronicPaymentMethod::FullPayment, identifiers: "RRN=123456789012", additionalInformation: "Карта *1234");
        $kkm->addElectronicPayment(amount: 40, paymentMethod: ElectronicPaymentMethod::FullPayment, identifiers: "RRN=987654321000", additionalInformation: "СБП");
        $line1 = $kkm->addPosition("Вода 1л.", 1, 100.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 100;
        $line1->taxSum = 0;
        $line1->measureOfQuantity = MeasureOfQuantity::Piece;
        $kkm->electronicPayment = 100;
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
