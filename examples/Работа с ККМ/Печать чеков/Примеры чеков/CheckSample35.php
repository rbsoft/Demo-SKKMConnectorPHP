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
    'title' => 'Все признаки предмета расчета',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $line1 = $kkm->addPosition("Товар", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 1;
        $line1->taxSum = 0;
        $line1->measureOfQuantity = MeasureOfQuantity::Piece;
        $line2 = $kkm->addPosition("Подакцизный товар", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::ExcisableGoods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line2->price = 1;
        $line2->taxSum = 0;
        $line2->measureOfQuantity = MeasureOfQuantity::Piece;
        $line3 = $kkm->addPosition("Работа", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::Work, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line3->price = 1;
        $line3->taxSum = 0;
        $line3->measureOfQuantity = MeasureOfQuantity::Piece;
        $line4 = $kkm->addPosition("Услуга", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::Service, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line4->price = 1;
        $line4->taxSum = 0;
        $line4->measureOfQuantity = MeasureOfQuantity::Piece;
        $line5 = $kkm->addPosition("Ставка азартной игры", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::GamblingStake, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line5->price = 1;
        $line5->taxSum = 0;
        $line5->measureOfQuantity = MeasureOfQuantity::Piece;
        $line6 = $kkm->addPosition("Выигрыш азартной игры", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::GamblingPrize, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line6->price = 1;
        $line6->taxSum = 0;
        $line6->measureOfQuantity = MeasureOfQuantity::Piece;
        $line7 = $kkm->addPosition("Лотерейный билет", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::LotteryTicket, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line7->price = 1;
        $line7->taxSum = 0;
        $line7->measureOfQuantity = MeasureOfQuantity::Piece;
        $line8 = $kkm->addPosition("Выигрыш лотереи", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::LotteryPrize, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line8->price = 1;
        $line8->taxSum = 0;
        $line8->measureOfQuantity = MeasureOfQuantity::Piece;
        $line9 = $kkm->addPosition("Предоставление РИД", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::IntellectualProperty, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line9->price = 1;
        $line9->taxSum = 0;
        $line9->measureOfQuantity = MeasureOfQuantity::Piece;
        $line10 = $kkm->addPosition("Платёж", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::Advance, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line10->price = 1;
        $line10->taxSum = 0;
        $line10->measureOfQuantity = MeasureOfQuantity::Piece;
        $line11 = $kkm->addPosition("Агентское вознаграждение", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::AgentFee, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line11->price = 1;
        $line11->taxSum = 0;
        $line11->measureOfQuantity = MeasureOfQuantity::Piece;
        $line12 = $kkm->addPosition("Составной предмет расчёта", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::Payout, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line12->price = 1;
        $line12->taxSum = 0;
        $line12->measureOfQuantity = MeasureOfQuantity::Piece;
        $line13 = $kkm->addPosition("Иной предмет расчёта", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::Other, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line13->price = 1;
        $line13->taxSum = 0;
        $line13->measureOfQuantity = MeasureOfQuantity::Piece;
        $line14 = $kkm->addPosition("Имущественное право", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::PropertyRight, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line14->price = 1;
        $line14->taxSum = 0;
        $line14->measureOfQuantity = MeasureOfQuantity::Piece;
        $line15 = $kkm->addPosition("Внереализационный доход", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::NonOperatingIncome, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line15->price = 1;
        $line15->taxSum = 0;
        $line15->measureOfQuantity = MeasureOfQuantity::Piece;
        $line16 = $kkm->addPosition("Страховые взносы", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::OtherPayments, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line16->price = 1;
        $line16->taxSum = 0;
        $line16->measureOfQuantity = MeasureOfQuantity::Piece;
        $line17 = $kkm->addPosition("Торговый сбор", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::TradeFee, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line17->price = 1;
        $line17->taxSum = 0;
        $line17->measureOfQuantity = MeasureOfQuantity::Piece;
        $line18 = $kkm->addPosition("Курортный сбор", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::TouristTax, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line18->price = 1;
        $line18->taxSum = 0;
        $line18->measureOfQuantity = MeasureOfQuantity::Piece;
        $line19 = $kkm->addPosition("Залог", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::Deposit, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line19->price = 1;
        $line19->taxSum = 0;
        $line19->measureOfQuantity = MeasureOfQuantity::Piece;
        $line20 = $kkm->addPosition("Расход", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::Expense, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line20->price = 1;
        $line20->taxSum = 0;
        $line20->measureOfQuantity = MeasureOfQuantity::Piece;
        $line21 = $kkm->addPosition("Взносы на ОПС ИП", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::PensionContributionIp, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line21->price = 1;
        $line21->taxSum = 0;
        $line21->measureOfQuantity = MeasureOfQuantity::Piece;
        $line22 = $kkm->addPosition("Взносы на ОПС", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::PensionContribution, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line22->price = 1;
        $line22->taxSum = 0;
        $line22->measureOfQuantity = MeasureOfQuantity::Piece;
        $line23 = $kkm->addPosition("Взносы на ОМС ИП", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::MedicalContributionIp, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line23->price = 1;
        $line23->taxSum = 0;
        $line23->measureOfQuantity = MeasureOfQuantity::Piece;
        $line24 = $kkm->addPosition("Взносы на ОМС", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::MedicalContribution, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line24->price = 1;
        $line24->taxSum = 0;
        $line24->measureOfQuantity = MeasureOfQuantity::Piece;
        $line25 = $kkm->addPosition("Взносы на ОСС", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::SocialContribution, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line25->price = 1;
        $line25->taxSum = 0;
        $line25->measureOfQuantity = MeasureOfQuantity::Piece;
        $line26 = $kkm->addPosition("Платёж казино", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::CasinoPayment, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line26->price = 1;
        $line26->taxSum = 0;
        $line26->measureOfQuantity = MeasureOfQuantity::Piece;
        $line27 = $kkm->addPosition("Выдача денежных средств", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::CashWithdrawalByAgent, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line27->price = 1;
        $line27->taxSum = 0;
        $line27->measureOfQuantity = MeasureOfQuantity::Piece;
        $line28 = $kkm->addPosition("АТНМ", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::АТНМ, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line28->price = 1;
        $line28->taxSum = 0;
        $line28->measureOfQuantity = MeasureOfQuantity::Piece;
        $line29 = $kkm->addPosition("АТМ", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::АТМ, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line29->price = 1;
        $line29->taxSum = 0;
        $line29->measureOfQuantity = MeasureOfQuantity::Piece;
        $line30 = $kkm->addPosition("ТНМ", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::ТНМ, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line30->price = 1;
        $line30->taxSum = 0;
        $line30->measureOfQuantity = MeasureOfQuantity::Piece;
        $line31 = $kkm->addPosition("ТМ", 1, 1.0, TaxRate::None, signCalculationObject: SignCalculationObject::ТМ, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line31->price = 1;
        $line31->taxSum = 0;
        $line31->measureOfQuantity = MeasureOfQuantity::Piece;
        $kkm->cash = 31.0;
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
