<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Dto\Enums\CheckType;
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
    'title' => 'Чек с нефискальными строками',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate, string $filePath = ''): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $kkm->addText("Заголовок чека", PrintFont::H1, PrintAlignment::Center);
        $kkm->addSeparatorLine(LineStyle::Solid);
        $line1 = $kkm->addPosition("Вода 1л.", 1, 50.0, TaxRate::Vat20, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 50;
        $line1->taxSum = 8.33;
        $line1->measureOfQuantity = MeasureOfQuantity::Piece;
        $kkm->addText("Спасибо за покупку", PrintFont::Small, PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::QR, "https://shop.ru/loyalty", PrintAlignment::Center);
        $kkm->addBarcode(BarcodeType::EAN13, "4601234567890", PrintAlignment::Left);
        $line12 = $kkm->addPicture($filePath, PictureAlignment::Center);
        $line12->width = 1;
        $line12->height = 1;
        $kkm->addSeparatorLine(LineStyle::Bold);
        $kkm->addSeparatorLine(LineStyle::Dashed);
        $kkm->addSeparatorLine(LineStyle::Dotted);
        $kkm->addSeparatorLine(LineStyle::Double);
        $kkm->addText("https://nalog.gov.ru");
        $kkm->cash = 50.0;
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
