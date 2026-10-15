<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Асинхронная печать чека возврата по ФП',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $kkm->isElectronically = false;
        $kkm->additionalAttribute = "1775661887";
        $kkm->customerInfo = "ООО 'Рога и Копыта'";
        $kkm->customerEmail = "kuznicov@mail.ru";
        $kkm->customerVatin = "500100732259";
        $line1 = $kkm->addPosition("Бутылка с водой 1л.", 1, 73.18, TaxRate::Vat20, signCalculationObject: SignCalculationObject::Service, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 73.18;
        $line1->discountSum = 0;
        $line1->department = 1;
        $line1->taxSum = 0;
        $kkm->cash = 90;
        $kkm->printCheckAsync();
        if ($kkm->ok)
            echo ("Чек поставлен в очередь. Идентификатор документа (docId): {$kkm->documentId}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
