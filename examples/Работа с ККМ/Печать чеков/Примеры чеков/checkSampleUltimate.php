<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\AgentType;
use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Dto\Enums\CheckTimeZone;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\ElectronicPaymentMethod;
use Skkm\Connector\Dto\Enums\LineStyle;
use Skkm\Connector\Dto\Enums\MeasureOfQuantity;
use Skkm\Connector\Dto\Enums\PictureAlignment;
use Skkm\Connector\Dto\Enums\PrintAlignment;
use Skkm\Connector\Dto\Enums\PrintFont;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Комплексный чек: все объекты, НДС, агент, маркировка',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate, string $filePath = ''): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier("Иванов И. И.", "500100732259");
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $kkm->documentId = "a7c4e2b1-9d58-4f06-8c3a-1b2e4d6f8091";
        $kkm->timeZone = CheckTimeZone::MskPlus5;
        $kkm->senderEmail = "ivanov@mail.ru";
        $kkm->saleAddress = "г. Москва, ул. Ленина, д. 1";
        $kkm->saleLocation = "https://shop.ru";
        $kkm->textBefore = "Текст 1";
        $kkm->textAfter = "Текст 2";

        $kkm->customerInfo = "ООО Ромашка";
        $kkm->customerVatin = "7701234560";
        $kkm->customerEmail = "ivanov@mail.ru";
        $kkm->customerPhone = "+79001234567";
        $kkm->customerDateOfBirth = "01.01.1990";
        $kkm->customerCitizenship = "643";
        $kkm->customerDocumentTypeCode = "21";
        $kkm->customerDocumentData = "4509 123456";
        $kkm->customerAddress = "г. Москва, ул. Ленина, д. 1";

        $kkm->agentSign = AgentType::Agent;
        $kkm->payingAgentOperation = "Приём платежей";
        $kkm->payingAgentPhone = ["+79001234567"];
        $kkm->receivePaymentsOperatorPhone = ["+79001234567"];
        $kkm->moneyTransferOperatorPhone = ["+79001234567"];
        $kkm->moneyTransferOperatorName = "ООО Рога и копыта";
        $kkm->moneyTransferOperatorAddress = "г. Москва, ул. Ленина, д. 1";
        $kkm->moneyTransferOperatorVatin = "7701234560";
        $kkm->vendorName = "ООО Ромашка";
        $kkm->vendorVatin = "7701234560";
        $kkm->vendorPhones = ["+79001234567", "+79007654321"];

        $kkm->userAttributeName = "НомерЗаказа";
        $kkm->userAttributeValue = "42";
        $kkm->operationalAttributeDateTime = "03.09.2026";
        $kkm->operationalAttributeOperationId = 42;
        $kkm->operationalAttributeData = "Оплата по договору";
        $kkm->industryIdentifierFoiv = "030";
        $kkm->industryAttributeDocumentDate = "21.11.2023";
        $kkm->industryAttributeDocumentNumber = "1944";
        $kkm->industryAttributeValue = "UUID=8f3a9d1c-7e2b-4a5f-9c8d-1e2f3a4b5c6d&Time=1746530733410";

        $kkm->addElectronicPayment(
            amount: 10,
            paymentMethod: ElectronicPaymentMethod::FullPrepayment,
            identifiers: "M=0",
            additionalInformation: "Не определено",
        );
        $kkm->addElectronicPayment(
            amount: 10,
            paymentMethod: ElectronicPaymentMethod::PartialPrepayment,
            identifiers: "M=1",
            additionalInformation: "Банковская карта",
        );
        $kkm->addElectronicPayment(
            amount: 10,
            paymentMethod: ElectronicPaymentMethod::Advance,
            identifiers: "M=2",
            additionalInformation: "СБП",
        );
        $kkm->addElectronicPayment(
            amount: 10,
            paymentMethod: ElectronicPaymentMethod::FullPayment,
            identifiers: "RRN=123456789012",
            additionalInformation: "Карта *1234",
        );
        $kkm->addElectronicPayment(
            amount: 10,
            paymentMethod: ElectronicPaymentMethod::PartialPaymentAndCredit,
            identifiers: "M=4",
            additionalInformation: "Перевод с банка",
        );
        $kkm->addElectronicPayment(
            amount: 10,
            paymentMethod: ElectronicPaymentMethod::CreditTransfer,
            identifiers: "M=5",
            additionalInformation: "Эл. кошелёк",
        );
        $kkm->addElectronicPayment(
            amount: 10,
            paymentMethod: ElectronicPaymentMethod::CreditPayment,
            identifiers: "M=6",
            additionalInformation: "Иной безнал",
        );

        $kkm->addText("[center]Комплексный чек: объекты, НДС, агент, маркировка", PrintFont::Big, PrintAlignment::Center);
        $kkm->addSeparatorLine(LineStyle::Dotted);

        $line1 = $kkm->addPosition("Товар", 2, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPrepayment);
        $line1->price = 6;
        $line1->discountSum = 2;
        $line1->taxSum = 0;
        $line1->department = 1;
        $line1->productCode = "2208 20 290 0";
        $line1->additionalAttribute = "Доп. реквизит товара";
        $line1->measureOfQuantity = MeasureOfQuantity::Piece;
        $line1->payingAgentOperation = "Приём платежей";
        $line1->payingAgentPhone = ["+79001234567"];
        $line1->receivePaymentsOperatorPhone = ["+79001234567"];
        $line1->moneyTransferOperatorPhone = ["+79001234567"];
        $line1->moneyTransferOperatorName = "ООО Рога и копыта";
        $line1->moneyTransferOperatorAddress = "г. Москва, ул. Ленина, д. 1";
        $line1->moneyTransferOperatorVatin = "7701234560";
        $line1->vendorName = "ООО Ромашка";
        $line1->vendorVatin = "7701234560";
        $line1->vendorPhones = ["+79001234567", "+79007654321"];

        $line2 = $kkm->addPosition("Подакцизный товар", 1, 10.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::ExcisableGoods, signMethodCalculation: SignMethodCalculation::PartialPrepayment);
        $line2->price = 10;
        $line2->discountSum = 0;
        $line2->taxSum = 1.67;
        $line2->department = 2;
        $line2->productCode = "2402 20 900 0";
        $line2->additionalAttribute = "Подакциз";
        $line2->exciseAmount = 5.5;
        $line2->countryOfOrigin = "643";
        $line2->customsDeclaration = "10009100/220211/0001122";
        $line2->measureOfQuantity = MeasureOfQuantity::Piece;
        $line2->agentSign = AgentType::Agent;
        $line2->payingAgentOperation = "Приём платежей";
        $line2->payingAgentPhone = ["+79001234567"];
        $line2->receivePaymentsOperatorPhone = ["+79001234567"];
        $line2->moneyTransferOperatorPhone = ["+79001234567"];
        $line2->moneyTransferOperatorName = "ООО Рога и копыта";
        $line2->moneyTransferOperatorAddress = "г. Москва, ул. Ленина, д. 1";
        $line2->moneyTransferOperatorVatin = "7701234560";

        $line3 = $kkm->addPosition("Работа", 1, 10.0, TaxRate::Vat5, signCalculationObject: SignCalculationObject::Work, signMethodCalculation: SignMethodCalculation::Advance);
        $line3->price = 10;
        $line3->taxSum = 0;
        $line3->measureOfQuantity = MeasureOfQuantity::Piece;
        $line3->agentSign = AgentType::Agent;
        $line3->vendorName = "ООО Ромашка";
        $line3->vendorVatin = "7701234560";
        $line3->vendorPhones = ["+79001234567", "+79007654321"];

        $line4 = $kkm->addPosition("Услуга", 1, 10.0, TaxRate::Vat5_105, signCalculationObject: SignCalculationObject::Service, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line4->price = 10;
        $line4->taxSum = 0;
        $line4->measureOfQuantity = MeasureOfQuantity::Piece;
        $line4->agentSign = AgentType::Agent;
        $line4->payingAgentOperation = "Приём платежей";
        $line4->payingAgentPhone = ["+79001234567"];
        $line4->receivePaymentsOperatorPhone = ["+79001234567"];
        $line4->moneyTransferOperatorPhone = ["+79001234567"];
        $line4->moneyTransferOperatorName = "ООО Рога и копыта";
        $line4->moneyTransferOperatorAddress = "г. Москва, ул. Ленина, д. 1";
        $line4->moneyTransferOperatorVatin = "7701234560";
        $line4->vendorName = "ООО Ромашка";
        $line4->vendorVatin = "7701234560";
        $line4->vendorPhones = ["+79001234567", "+79007654321"];

        $line5 = $kkm->addPosition("Ставка азартной игры", 1, 10.0, TaxRate::Vat7, signCalculationObject: SignCalculationObject::GamblingStake, signMethodCalculation: SignMethodCalculation::PartialPaymentAndCredit);
        $line5->price = 10;
        $line5->taxSum = 0;
        $line5->measureOfQuantity = MeasureOfQuantity::Piece;
        $line5->agentSign = AgentType::Agent;
        $line6 = $kkm->addPosition("Выигрыш азартной игры", 1, 10.0, TaxRate::Vat7_107, signCalculationObject: SignCalculationObject::GamblingPrize, signMethodCalculation: SignMethodCalculation::CreditTransfer);
        $line6->price = 10;
        $line6->taxSum = 0;
        $line6->measureOfQuantity = MeasureOfQuantity::Piece;
        $line6->agentSign = AgentType::Agent;
        $line7 = $kkm->addPosition("Лотерейный билет", 1, 10.0, TaxRate::Vat10, signCalculationObject: SignCalculationObject::LotteryTicket, signMethodCalculation: SignMethodCalculation::CreditPayment);
        $line7->price = 10;
        $line7->taxSum = 0;
        $line7->measureOfQuantity = MeasureOfQuantity::Piece;
        $line7->agentSign = AgentType::Agent;
        $line8 = $kkm->addPosition("Выигрыш лотереи", 1, 10.0, TaxRate::Vat10_110, signCalculationObject: SignCalculationObject::LotteryPrize, signMethodCalculation: SignMethodCalculation::FullPrepayment);
        $line8->price = 10;
        $line8->taxSum = 0;
        $line8->measureOfQuantity = MeasureOfQuantity::Piece;
        $line8->agentSign = AgentType::Agent;
        $line9 = $kkm->addPosition("Предоставление РИД", 1, 10.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::IntellectualProperty, signMethodCalculation: SignMethodCalculation::PartialPrepayment);
        $line9->price = 10;
        $line9->taxSum = 0;
        $line9->measureOfQuantity = MeasureOfQuantity::Piece;
        $line9->agentSign = AgentType::Agent;
        $line10 = $kkm->addPosition("Платёж", 1, 10.0, TaxRate::Vat20_120, signCalculationObject: SignCalculationObject::Advance, signMethodCalculation: SignMethodCalculation::Advance);
        $line10->price = 10;
        $line10->taxSum = 0;
        $line10->measureOfQuantity = MeasureOfQuantity::Piece;
        $line10->agentSign = AgentType::Agent;
        $line11 = $kkm->addPosition("Агентское вознаграждение", 1, 10.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::AgentFee, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line11->price = 10;
        $line11->taxSum = 0;
        $line11->measureOfQuantity = MeasureOfQuantity::Piece;
        $line11->agentSign = AgentType::Agent;
        $line12 = $kkm->addPosition("Составной предмет расчёта", 1, 10.0, TaxRate::Vat20_120, signCalculationObject: SignCalculationObject::Payout, signMethodCalculation: SignMethodCalculation::PartialPaymentAndCredit);
        $line12->price = 10;
        $line12->taxSum = 0;
        $line12->measureOfQuantity = MeasureOfQuantity::Piece;
        $line12->agentSign = AgentType::Agent;
        $line13 = $kkm->addPosition("Иной предмет расчёта", 1, 10.0, TaxRate::Vat22, signCalculationObject: SignCalculationObject::Other, signMethodCalculation: SignMethodCalculation::CreditTransfer);
        $line13->price = 10;
        $line13->taxSum = 0;
        $line13->measureOfQuantity = MeasureOfQuantity::Other;
        $line13->agentSign = AgentType::Agent;
        $line14 = $kkm->addPosition("Имущественное право", 1, 10.0, TaxRate::Vat22_122, signCalculationObject: SignCalculationObject::PropertyRight, signMethodCalculation: SignMethodCalculation::CreditPayment);
        $line14->price = 10;
        $line14->taxSum = 0;
        $line14->measureOfQuantity = MeasureOfQuantity::Piece;
        $line14->agentSign = AgentType::Agent;
        $line15 = $kkm->addPosition("Внереализационный доход", 1, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::NonOperatingIncome, signMethodCalculation: SignMethodCalculation::FullPrepayment);
        $line15->price = 10;
        $line15->taxSum = 0;
        $line15->measureOfQuantity = MeasureOfQuantity::Piece;
        $line15->agentSign = AgentType::Agent;
        $line16 = $kkm->addPosition("Страховые взносы", 1, 10.0, TaxRate::Vat0, signCalculationObject: SignCalculationObject::OtherPayments, signMethodCalculation: SignMethodCalculation::PartialPrepayment);
        $line16->price = 10;
        $line16->taxSum = 0;
        $line16->measureOfQuantity = MeasureOfQuantity::Piece;
        $line16->agentSign = AgentType::Agent;
        $line17 = $kkm->addPosition("Торговый сбор", 1, 10.0, TaxRate::Vat5, signCalculationObject: SignCalculationObject::TradeFee, signMethodCalculation: SignMethodCalculation::Advance);
        $line17->price = 10;
        $line17->taxSum = 0;
        $line17->measureOfQuantity = MeasureOfQuantity::Piece;
        $line17->agentSign = AgentType::Agent;
        $line18 = $kkm->addPosition("Курортный сбор", 1, 10.0, TaxRate::Vat5_105, signCalculationObject: SignCalculationObject::TouristTax, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line18->price = 10;
        $line18->taxSum = 0;
        $line18->measureOfQuantity = MeasureOfQuantity::Piece;
        $line18->agentSign = AgentType::Agent;
        $line19 = $kkm->addPosition("Залог", 1, 10.0, TaxRate::Vat7, signCalculationObject: SignCalculationObject::Deposit, signMethodCalculation: SignMethodCalculation::PartialPaymentAndCredit);
        $line19->price = 10;
        $line19->taxSum = 0;
        $line19->measureOfQuantity = MeasureOfQuantity::Piece;
        $line19->agentSign = AgentType::Agent;
        $line20 = $kkm->addPosition("Расход", 1, 10.0, TaxRate::Vat7_107, signCalculationObject: SignCalculationObject::Expense, signMethodCalculation: SignMethodCalculation::CreditTransfer);
        $line20->price = 10;
        $line20->taxSum = 0;
        $line20->measureOfQuantity = MeasureOfQuantity::Piece;
        $line20->agentSign = AgentType::Agent;
        $line21 = $kkm->addPosition("Взносы на ОПС ИП", 1, 10.0, TaxRate::Vat10, signCalculationObject: SignCalculationObject::PensionContributionIp, signMethodCalculation: SignMethodCalculation::CreditPayment);
        $line21->price = 10;
        $line21->taxSum = 0;
        $line21->measureOfQuantity = MeasureOfQuantity::Piece;
        $line21->agentSign = AgentType::Agent;
        $line22 = $kkm->addPosition("Взносы на ОПС", 1, 10.0, TaxRate::Vat10_110, signCalculationObject: SignCalculationObject::PensionContribution, signMethodCalculation: SignMethodCalculation::FullPrepayment);
        $line22->price = 10;
        $line22->taxSum = 0;
        $line22->measureOfQuantity = MeasureOfQuantity::Piece;
        $line22->agentSign = AgentType::Agent;
        $line23 = $kkm->addPosition("Взносы на ОМС ИП", 1, 10.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::MedicalContributionIp, signMethodCalculation: SignMethodCalculation::PartialPrepayment);
        $line23->price = 10;
        $line23->taxSum = 0;
        $line23->measureOfQuantity = MeasureOfQuantity::Piece;
        $line23->agentSign = AgentType::Agent;
        $line24 = $kkm->addPosition("Взносы на ОМС", 1, 10.0, TaxRate::Vat20_120, signCalculationObject: SignCalculationObject::MedicalContribution, signMethodCalculation: SignMethodCalculation::Advance);
        $line24->price = 10;
        $line24->taxSum = 0;
        $line24->measureOfQuantity = MeasureOfQuantity::Piece;
        $line24->agentSign = AgentType::Agent;
        $line25 = $kkm->addPosition("Взносы на ОСС", 1, 10.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::SocialContribution, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line25->price = 10;
        $line25->taxSum = 0;
        $line25->measureOfQuantity = MeasureOfQuantity::Piece;
        $line25->agentSign = AgentType::Agent;
        $line26 = $kkm->addPosition("Платёж казино", 1, 10.0, TaxRate::Vat20_120, signCalculationObject: SignCalculationObject::CasinoPayment, signMethodCalculation: SignMethodCalculation::PartialPaymentAndCredit);
        $line26->price = 10;
        $line26->taxSum = 0;
        $line26->measureOfQuantity = MeasureOfQuantity::Piece;
        $line26->agentSign = AgentType::Agent;
        $line27 = $kkm->addPosition("Выдача денежных средств", 1, 10.0, TaxRate::Vat22, signCalculationObject: SignCalculationObject::CashWithdrawalByAgent, signMethodCalculation: SignMethodCalculation::CreditTransfer);
        $line27->price = 10;
        $line27->taxSum = 0;
        $line27->measureOfQuantity = MeasureOfQuantity::Piece;
        $line27->agentSign = AgentType::Agent;

        $line28 = $kkm->addPosition("АТНМ", 1, 10.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::АТНМ, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line28->price = 10;
        $line28->taxSum = 1.67;
        $line28->measureOfQuantity = MeasureOfQuantity::Piece;
        $line28->agentSign = AgentType::Agent;
        $line28->exciseAmount = 12.3;
        $line28->countryOfOrigin = "276";
        $line28->customsDeclaration = "10009100/140923/0001122";
        $line28->productCode = "2208 20 290 0";

        $line29 = $kkm->addPosition("АТМ", 1, 10.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::АТМ, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line29->price = 10;
        $line29->taxSum = 1.67;
        $line29->measureOfQuantity = MeasureOfQuantity::Piece;
        $line29->agentSign = AgentType::Agent;
        $line29->exciseAmount = 185.4;
        $line29->countryOfOrigin = "276";
        $line29->customsDeclaration = "10009100/140923/0001122";
        $line29->productCode = "2208 20 290 0";
        $line29->additionalAttribute = "Импорт АТМ";
        $line29->markingCode = "MDEwNDYwMTkwNzAwMjgwNTIxNUR0RDJReUlCSjVrYR05MUYwMTMdOTJnajR4alVwdzlCZHVLUXZhT3pNYmFyeGhkVFRqWmp1cFR0RkFZOTl0WmhVPQ==";
        $line29->goodCodeGtin = "04601907002805";
        $line29->industryIdentifierFoiv = "030";
        $line29->industryAttributeDocumentDate = "21.11.2023";
        $line29->industryAttributeDocumentNumber = "1944";
        $line29->industryAttributeValue = "UUID=8f3a9d1c-7e2b-4a5f-9c8d-1e2f3a4b5c6d&Time=1746530733410";

        $line30 = $kkm->addPosition("ТНМ", 1, 10.0, TaxRate::Vat10, signCalculationObject: SignCalculationObject::ТНМ, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line30->price = 10;
        $line30->taxSum = 0;
        $line30->measureOfQuantity = MeasureOfQuantity::Piece;
        $line30->agentSign = AgentType::Agent;
        $line30->productCode = "0402 10 190 0";

        $line31 = $kkm->addPosition("ТМ", 1, 10.0, TaxRate::Vat10, signCalculationObject: SignCalculationObject::ТМ, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line31->price = 10;
        $line31->taxSum = 0.91;
        $line31->measureOfQuantity = MeasureOfQuantity::Piece;
        $line31->agentSign = AgentType::Agent;
        $line31->markingCode = "MDEwNDYwNzAxMDM1MDI0NjIxNURzPkpSak5FIWpaIR05M2RHVno=";
        $line31->fractionalQuantityNumerator = 1;
        $line31->fractionalQuantityDenominator = 4;
        $line31->industryIdentifierFoiv = "030";
        $line31->industryAttributeDocumentDate = "21.11.2023";
        $line31->industryAttributeDocumentNumber = "1944";
        $line31->industryAttributeValue = "UUID=8f3a9d1c-7e2b-4a5f-9c8d-1e2f3a4b5c6d&Time=1746530733410";

        $line32 = $kkm->addPosition("Сыр", 0.5, 10.0, TaxRate::Vat10, signCalculationObject: SignCalculationObject::ТМ, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line32->price = 20;
        $line32->taxSum = 0.91;
        $line32->measureOfQuantity = MeasureOfQuantity::Kilogram;
        $line32->agentSign = AgentType::Agent;
        $line32->markingCode = "MDEwNDYwMjIyMDAwNjU0OTIxNW9wRmNtSx05M2RHVno=";
        $line32->industryIdentifierFoiv = "030";
        $line32->industryAttributeDocumentDate = "21.11.2023";
        $line32->industryAttributeDocumentNumber = "1944";
        $line32->industryAttributeValue = "UUID=8f3a9d1c-7e2b-4a5f-9c8d-1e2f3a4b5c6d&Time=1746530733410";

        $kkm->addBarcode(BarcodeType::CODE128, "ABC-12345", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::QR, "https://shop.ru", PrintAlignment::Center);
        $kkm->addPicture($filePath, PictureAlignment::Right);
        $kkm->addSeparatorLine(LineStyle::Dotted);

        $kkm->cash = 50;
        $kkm->electronicPayment = 70;
        $kkm->advancePayment = 70;
        $kkm->credit = 70;
        $kkm->cashProvision = 60;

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
