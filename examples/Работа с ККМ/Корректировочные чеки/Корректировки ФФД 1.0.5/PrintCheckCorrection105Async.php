<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Cashier;
use Skkm\Connector\Dto\Correction105Taxes;
use Skkm\Connector\Dto\CorrectionData;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Payments;
use Skkm\Connector\Dto\Positions\FiscalLine;
use Skkm\Connector\ServerKkm;
use Skkm\Connector\Dto\Enums\TaxRate;

return [
    'group' => 'Работа с ККМ|Корректировочные чеки|Корректировки ФФД 1.0.5',
    'title' => 'Асинхронная печать коррекции 1.0.5',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::CorrectionSale);
        $kkm->correctionType = CorrectionTypes::Самостоятельно;
        $kkm->correctionDescription = 'Основание коррекции';
        $kkm->correctionDate = date('Y-m-d');
        $kkm->correctionSumTax20 = '16.67';
        $pos1 = $kkm->addPosition(
            name: 'Товар по коррекции 1.05',
            quantity: 1,
            sum: 100,
            tax: TaxRate::Vat20,
        );
        $pos1->price = 100;
        $kkm->cash = 100;
        $kkm->printCheckCorrection105Async();

        if ($kkm->ok)
            echo ("Чек коррекции поставлен в очередь. Идентификатор документа (docId): {$kkm->documentId}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
