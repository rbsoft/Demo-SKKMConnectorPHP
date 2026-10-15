<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\MeasureOfQuantity;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Все признаки способа расчета',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $line1 = $kkm->addPosition("Предоплата 100%", 1, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPrepayment);
        $line1->price = 10;
        $line1->taxSum = 0;
        $line1->measureOfQuantity = MeasureOfQuantity::Piece;
        $line2 = $kkm->addPosition("Предоплата", 1, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::PartialPrepayment);
        $line2->price = 10;
        $line2->taxSum = 0;
        $line2->measureOfQuantity = MeasureOfQuantity::Piece;
        $line3 = $kkm->addPosition("Аванс", 1, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::Advance);
        $line3->price = 10;
        $line3->taxSum = 0;
        $line3->measureOfQuantity = MeasureOfQuantity::Piece;
        $line4 = $kkm->addPosition("Полный расчёт", 1, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line4->price = 10;
        $line4->taxSum = 0;
        $line4->measureOfQuantity = MeasureOfQuantity::Piece;
        $line5 = $kkm->addPosition("Частичный расчёт", 1, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::PartialPaymentAndCredit);
        $line5->price = 10;
        $line5->taxSum = 0;
        $line5->measureOfQuantity = MeasureOfQuantity::Piece;
        $line6 = $kkm->addPosition("Передача в кредит", 1, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::CreditTransfer);
        $line6->price = 10;
        $line6->taxSum = 0;
        $line6->measureOfQuantity = MeasureOfQuantity::Piece;
        $line7 = $kkm->addPosition("Оплата кредита", 1, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::CreditPayment);
        $line7->price = 10;
        $line7->taxSum = 0;
        $line7->measureOfQuantity = MeasureOfQuantity::Piece;
        $kkm->cash = 70.0;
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
