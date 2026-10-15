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
    'title' => 'Печать чека возврата',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Usn);
        $kkm->newCheck(CheckType::Sale);
        $kkm->customerInfo = "ООО 'Рога и Копыта'";
        $kkm->customerEmail = "kuznicov@mail.ru";
        $kkm->customerVatin = "500100732259";
        $kkm->cash = 90;
        $line1 = $kkm->addPosition("Бутылка с водой 1л.", 1, 60, TaxRate::Vat20, signCalculationObject: SignCalculationObject::Advance, signMethodCalculation: SignMethodCalculation::FullPrepayment);
        $line1->price = 60;
        $line1->discountSum = 0;
        $line1->department = 1;
        $line1->taxSum = 0;
        $line2 = $kkm->addPosition("SIMTEK манжета переходная D50х32", 1, 21.85, TaxRate::None, signCalculationObject: SignCalculationObject::Advance, signMethodCalculation: SignMethodCalculation::FullPrepayment);
        $line2->price = 21.85;
        $line2->discountSum = 0;
        $line2->department = 1;
        $line2->taxSum = 0;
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
