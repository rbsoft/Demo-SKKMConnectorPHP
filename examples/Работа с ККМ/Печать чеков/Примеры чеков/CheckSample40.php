<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\PrintAlignment;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Все виды штрихкода',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $line1 = $kkm->addPosition("Вода 1л.", 1, 10.0, TaxRate::None, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 10;
        $line1->taxSum = 0;
        $kkm->addBarcode(BarcodeType::QR, "https://shop.ru/check", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::EAN13, "4601234567893", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::EAN8, "96385074", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::CODE128, "ABC-12345", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::CODE39, "CODE39-TEST", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::CODE93, "CODE93", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::PDF417, "pdf417-payload", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::UPCA, "012345678905", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::UPCE, "04252614", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::ITF, "1234567890", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::CODABAR, "A123456A", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::CODE32, "01234567", PrintAlignment::Center);
        $kkm->cash = 10.0;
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
