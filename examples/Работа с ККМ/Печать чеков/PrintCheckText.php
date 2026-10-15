<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\LineStyle;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков',
    'title' => 'Печать чека с текстом',
    'sort' => 4,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);

        $kkm->newCheck(CheckType::Sale);

        $kkm->addPosition("Кофе американо", 1, 150, TaxRate::Vat20,
            SignCalculationObject::Goods, SignMethodCalculation::FullPayment);

        $kkm->addSeparatorLine(LineStyle::Dashed);
        $kkm->addText("Спасибо за покупку!");
        $kkm->addBarcode(BarcodeType::EAN13, "4600000000001");

        $kkm->cash = 150;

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
