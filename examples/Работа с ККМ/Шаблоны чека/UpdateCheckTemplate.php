<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Шаблоны чека',
    'title' => 'Изменение шаблона чека',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->newCheckTemplate('sale_template_01', CheckType::Sale, taxVariant: TaxSystem::Osn);
        $kkm->addPosition('Товар1', 1, 12, TaxRate::Vat0, SignCalculationObject::ТМ, SignMethodCalculation::FullPayment);
        $kkm->cash = 12;
        $kkm->updateCheckTemplate();

        return $kkm;
    },
];
