<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\FiscalizationReasonCode;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Фискализация',
    'title' => 'Асинхронная фискализация',
    'sort' => 1,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->fiscalizationRnNumber = '00031415926';
        $kkm->fiscalizationFn = '0123123123123';
        $kkm->fiscalizationCompanyName = "ООО 'Ромашка'";
        $kkm->fiscalizationVatin = '7722345678';
        $kkm->saleAddress = 'г.Улан-Удэ, ул.Виноградная, д11А, офис 25';
        $kkm->saleLocation = 'Офис';
        $kkm->fiscalizationTaxationSystems = [
            TaxSystem::Osn,
            TaxSystem::Usn,
            TaxSystem::UsnDr,
            TaxSystem::Esn,
            TaxSystem::Psn,
        ];
        $kkm->fiscalizationFfdVersionKkt = '1.2';
        $kkm->fiscalizationFfdVersionFn = '1.2';
        $kkm->fiscalizationIsEncrypted = false;
        $kkm->fiscalizationIsOffline = false;
        $kkm->fiscalizationIsBsoSign = true;
        $kkm->fiscalizationRegistrationLabelCodes = '3.1';
        $kkm->fiscalizationReasonCode = FiscalizationReasonCode::RequisitesChange;
        $kkm->fiscalizationOfdName = 'Тестовый ОФД';
        $kkm->fiscalizationOfdVatin = '1234554321';
        $kkm->fiscalizationFnsUrl = 'nalog.ru';
        $kkm->fiscalizationSenderEmail = 'ivanov@mail.ru';
        $kkm->fiscalizationIsMarking = true;
        $kkm->fiscalizationIsExcisable = true;
        $kkm->fiscalizationAsync();

        return $kkm;
    },
];
