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
    'title' => 'Все значения мер количества',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $line1 = $kkm->addPosition("Вода 1л.", 1, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 10;
        $line1->taxSum = 0;
        $line1->measureOfQuantity = MeasureOfQuantity::Piece;
        $line2 = $kkm->addPosition("Сахар 500г.", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line2->price = 10;
        $line2->taxSum = 0;
        $line2->measureOfQuantity = MeasureOfQuantity::Gram;
        $line3 = $kkm->addPosition("Мука 0.5кг.", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line3->price = 10;
        $line3->taxSum = 0;
        $line3->measureOfQuantity = MeasureOfQuantity::Kilogram;
        $line4 = $kkm->addPosition("Песок 0.5т.", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line4->price = 10;
        $line4->taxSum = 0;
        $line4->measureOfQuantity = MeasureOfQuantity::Tonne;
        $line5 = $kkm->addPosition("Ткань 0.5см.", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line5->price = 10;
        $line5->taxSum = 0;
        $line5->measureOfQuantity = MeasureOfQuantity::Centimeter;
        $line6 = $kkm->addPosition("Ткань 0.5дм.", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line6->price = 10;
        $line6->taxSum = 0;
        $line6->measureOfQuantity = MeasureOfQuantity::Decimeter;
        $line7 = $kkm->addPosition("Ткань 0.5м.", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line7->price = 10;
        $line7->taxSum = 0;
        $line7->measureOfQuantity = MeasureOfQuantity::Meter;
        $line8 = $kkm->addPosition("Плитка 0.5кв.см", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line8->price = 10;
        $line8->taxSum = 0;
        $line8->measureOfQuantity = MeasureOfQuantity::SquareCentimeter;
        $line9 = $kkm->addPosition("Плитка 0.5кв.дм", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line9->price = 10;
        $line9->taxSum = 0;
        $line9->measureOfQuantity = MeasureOfQuantity::SquareDecimeter;
        $line10 = $kkm->addPosition("Плитка 0.5кв.м", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line10->price = 10;
        $line10->taxSum = 0;
        $line10->measureOfQuantity = MeasureOfQuantity::SquareMeter;
        $line11 = $kkm->addPosition("Масло 0.5мл.", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line11->price = 10;
        $line11->taxSum = 0;
        $line11->measureOfQuantity = MeasureOfQuantity::Milliliter;
        $line12 = $kkm->addPosition("Молоко 0.5л.", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line12->price = 10;
        $line12->taxSum = 0;
        $line12->measureOfQuantity = MeasureOfQuantity::Liter;
        $line13 = $kkm->addPosition("Газ 0.5м3", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line13->price = 10;
        $line13->taxSum = 0;
        $line13->measureOfQuantity = MeasureOfQuantity::CubicMeter;
        $line14 = $kkm->addPosition("Электроэнергия", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line14->price = 10;
        $line14->taxSum = 0;
        $line14->measureOfQuantity = MeasureOfQuantity::KilowattHour;
        $line15 = $kkm->addPosition("Тепло", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line15->price = 10;
        $line15->taxSum = 0;
        $line15->measureOfQuantity = MeasureOfQuantity::Gigacalorie;
        $line16 = $kkm->addPosition("Аренда, сутки", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line16->price = 10;
        $line16->taxSum = 0;
        $line16->measureOfQuantity = MeasureOfQuantity::Day;
        $line17 = $kkm->addPosition("Аренда, час", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line17->price = 10;
        $line17->taxSum = 0;
        $line17->measureOfQuantity = MeasureOfQuantity::Hour;
        $line18 = $kkm->addPosition("Аренда, мин.", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line18->price = 10;
        $line18->taxSum = 0;
        $line18->measureOfQuantity = MeasureOfQuantity::Minute;
        $line19 = $kkm->addPosition("Аренда, сек.", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line19->price = 10;
        $line19->taxSum = 0;
        $line19->measureOfQuantity = MeasureOfQuantity::Second;
        $line20 = $kkm->addPosition("Файл, КБ", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line20->price = 10;
        $line20->taxSum = 0;
        $line20->measureOfQuantity = MeasureOfQuantity::Kilobyte;
        $line21 = $kkm->addPosition("Файл, МБ", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line21->price = 10;
        $line21->taxSum = 0;
        $line21->measureOfQuantity = MeasureOfQuantity::Megabyte;
        $line22 = $kkm->addPosition("Файл, ГБ", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line22->price = 10;
        $line22->taxSum = 0;
        $line22->measureOfQuantity = MeasureOfQuantity::Gigabyte;
        $line23 = $kkm->addPosition("Файл, ТБ", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line23->price = 10;
        $line23->taxSum = 0;
        $line23->measureOfQuantity = MeasureOfQuantity::Terabyte;
        $line24 = $kkm->addPosition("Прочее", 0.5, 5.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line24->price = 10;
        $line24->taxSum = 0;
        $line24->measureOfQuantity = MeasureOfQuantity::Other;
        $kkm->cash = 125.0;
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
