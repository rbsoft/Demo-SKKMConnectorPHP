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
    'title' => 'Все ставки НДС',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $line1 = $kkm->addPosition("Товар без НДС", 1, 100.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 100;
        $line1->taxSum = 0;
        $line1->measureOfQuantity = MeasureOfQuantity::Piece;
        $line2 = $kkm->addPosition("Товар НДС 0%", 1, 100.0, TaxRate::Vat0, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line2->price = 100;
        $line2->taxSum = 0;
        $line2->measureOfQuantity = MeasureOfQuantity::Piece;
        $line3 = $kkm->addPosition("Товар НДС 5%", 1, 100.0, TaxRate::Vat5, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line3->price = 100;
        $line3->taxSum = 0;
        $line3->measureOfQuantity = MeasureOfQuantity::Piece;
        $line4 = $kkm->addPosition("Товар НДС 5/105", 1, 100.0, TaxRate::Vat5_105, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line4->price = 100;
        $line4->taxSum = 0;
        $line4->measureOfQuantity = MeasureOfQuantity::Piece;
        $line5 = $kkm->addPosition("Товар НДС 7%", 1, 100.0, TaxRate::Vat7, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line5->price = 100;
        $line5->taxSum = 0;
        $line5->measureOfQuantity = MeasureOfQuantity::Piece;
        $line6 = $kkm->addPosition("Товар НДС 7/107", 1, 100.0, TaxRate::Vat7_107, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line6->price = 100;
        $line6->taxSum = 0;
        $line6->measureOfQuantity = MeasureOfQuantity::Piece;
        $line7 = $kkm->addPosition("Товар НДС 10%", 1, 100.0, TaxRate::Vat10, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line7->price = 100;
        $line7->taxSum = 0;
        $line7->measureOfQuantity = MeasureOfQuantity::Piece;
        $line8 = $kkm->addPosition("Товар НДС 10/110", 1, 100.0, TaxRate::Vat10_110, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line8->price = 100;
        $line8->taxSum = 0;
        $line8->measureOfQuantity = MeasureOfQuantity::Piece;
        $line9 = $kkm->addPosition("Товар НДС 18%", 1, 100.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line9->price = 100;
        $line9->taxSum = 0;
        $line9->measureOfQuantity = MeasureOfQuantity::Piece;
        $line10 = $kkm->addPosition("Товар НДС 18/118", 1, 100.0, TaxRate::Vat20_120, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line10->price = 100;
        $line10->taxSum = 0;
        $line10->measureOfQuantity = MeasureOfQuantity::Piece;
        $line11 = $kkm->addPosition("Товар НДС 20%", 1, 100.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line11->price = 100;
        $line11->taxSum = 0;
        $line11->measureOfQuantity = MeasureOfQuantity::Piece;
        $line12 = $kkm->addPosition("Товар НДС 20/120", 1, 100.0, TaxRate::Vat20_120, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line12->price = 100;
        $line12->taxSum = 0;
        $line12->measureOfQuantity = MeasureOfQuantity::Piece;
        $line13 = $kkm->addPosition("Товар НДС 22%", 1, 100.0, TaxRate::Vat22, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line13->price = 100;
        $line13->taxSum = 0;
        $line13->measureOfQuantity = MeasureOfQuantity::Piece;
        $line14 = $kkm->addPosition("Товар НДС 22/122", 1, 100.0, TaxRate::Vat22_122, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line14->price = 100;
        $line14->taxSum = 0;
        $line14->measureOfQuantity = MeasureOfQuantity::Piece;
        $kkm->cash = 1400;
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
