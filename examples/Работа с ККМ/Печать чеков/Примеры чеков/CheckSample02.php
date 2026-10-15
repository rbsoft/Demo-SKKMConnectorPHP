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
    'title' => 'Подакцизный товар',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Usn);
        $kkm->newCheck(CheckType::Sale);

        $kkm->isElectronically = true;
        $kkm->customerInfo = "ООО 'Рога и Копыта'";
        $kkm->customerVatin = "500100732259";
        $kkm->customerEmail = "kuznicov@mail.ru";
        $line1 = $kkm->addPosition("Бутылка с водой 1л.", 1, 10, TaxRate::Vat20, signCalculationObject: SignCalculationObject::ExcisableGoods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 10;
        $line1->department = 0;
        $line1->taxSum = 0;
        $line1->exciseAmount = 1;
        $line2 = $kkm->addPosition("Пиво", 3, 31.50, TaxRate::Vat20, signCalculationObject: SignCalculationObject::ExcisableGoods, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line2->price = 10.50;
        $line2->department = 1;
        $line2->taxSum = 0;
        $kkm->cash = 100.01;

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
