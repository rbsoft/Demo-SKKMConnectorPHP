<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\CheckTimeZone;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\MeasureOfQuantity;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Электронный чек',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $kkm->timeZone = CheckTimeZone::Msk;
        $kkm->isElectronically = true;
        $kkm->isOperationOnline = true;
        $kkm->senderEmail = "ivanov@mail.ru";
        $kkm->saleAddress = "г. Москва, ул. Ленина, д. 1";
        $kkm->saleLocation = "https://shop.ru";
        $kkm->additionalAttribute = "6702704322";
        $kkm->textBefore = "Текст до товаров";
        $kkm->textAfter = "Текст после товаров";
        $kkm->customerInfo = "Иванов И. И.";
        $kkm->customerVatin = "500100732259";
        $kkm->customerEmail = "ivanov@mail.ru";
        $kkm->customerPhone = "+79001234567";
        $kkm->customerDateOfBirth = "01.01.1990";
        $kkm->customerCitizenship = "643";
        $kkm->customerDocumentTypeCode = "21";
        $kkm->customerDocumentData = "4509 123456";
        $kkm->customerAddress = "г. Москва, ул. Ленина, д. 1";
        $kkm->industryIdentifierFoiv = "030";
        $kkm->industryAttributeDocumentDate = "21.11.2023";
        $kkm->industryAttributeDocumentNumber = "1944";
        $kkm->industryAttributeValue = "UUID=8f3a9d1c-7e2b-4a5f-9c8d-1e2f3a4b5c6d&Time=1746530733410";
        $kkm->userAttributeName = "НомерЗаказа";
        $kkm->userAttributeValue = "42";
        $kkm->operationalAttributeDateTime = "03.07.2026";
        $kkm->operationalAttributeOperationId = 1;
        $kkm->operationalAttributeData = "Оплата по договору";
        $line1 = $kkm->addPosition("Услуга", 1, 250.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::Service, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 250;
        $line1->taxSum = 41.67;
        $line1->measureOfQuantity = MeasureOfQuantity::Piece;
        $kkm->cash = 250.0;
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
