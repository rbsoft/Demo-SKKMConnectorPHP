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
    'group' => 'Работа с ККМ|Печать чеков',
    'title' => 'Асинхронная печать чека',
    'sort' => 1,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->newCheck(CheckType::Sale);
        $kkm->setTaxType(TaxSystem::Envd);
        $kkm->isElectronically = false;
        $kkm->customerInfo = "ООО 'Рога и Копыта'";
        $kkm->customerVatin = "500100732259";
        $kkm->customerEmail = "kuznicov@mail.ru";
        $kkm->cash = 30;
        $line1 = $kkm->addPosition("Бутылка с водой 1л.", 1, 30, TaxRate::Vat0, signCalculationObject: SignCalculationObject::Service, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 30;
        $line1->discountSum = 0;
        $line1->department = 1;
        $line1->taxSum = 0;
        $line2 = $kkm->addPosition("Бутылка с крышкой (пустая) 4л.", 1, 30, TaxRate::Vat20, signCalculationObject: SignCalculationObject::Goods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line2->price = 30;
        $line2->discountSum = 0;
        $line2->department = 1;
        $line2->taxSum = 5;
        $line2->measureOfQuantity = MeasureOfQuantity::Piece;
        $kkm->printCheckAsync();
        if ($kkm->ok)
            echo ("Чек поставлен в очередь. Идентификатор документа (docId): {$kkm->documentId}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
