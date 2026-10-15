<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\AgentType;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков',
    'title' => 'Печать чека с агентом',
    'sort' => 3,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);

        $kkm->newCheck(CheckType::Sale);

        $kkm->addPosition("Оплата услуги через агента", 1, 500, TaxRate::Vat20,
            SignCalculationObject::Service, SignMethodCalculation::FullPayment);

        $kkm->agentSign = AgentType::PaymentAgent;
        $kkm->payingAgentOperation = "Приём платежей";
        $kkm->payingAgentPhone = [ "+74951234567" ];
        $kkm->receivePaymentsOperatorPhone = [ "+74951234567" ];
        $kkm->moneyTransferOperatorName = "НКО \"Оператор\"";
        $kkm->moneyTransferOperatorPhone = [ "+74957654321" ];
        $kkm->moneyTransferOperatorAddress = "г. Москва, ул. Ленина, 1";
        $kkm->moneyTransferOperatorVatin = "7700000000";

        $kkm->cash = 500;

        $kkm->printCheck();

        if ($kkm->ok)
            echo (
                "Чек пробит.\n" .
                "Имя устройства: {$kkm->deviceName}\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Фискальный признак документа: {$kkm->fiscalSign}\n" .
                "Номер фискального документа (ФД): {$kkm->checkNumber}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Номер ФН: {$kkm->fnNumber}\n" .
                "Регистрационный номер ККТ (РНМ): {$kkm->rnNumber}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "Дата и время документа по часам ФН: {$kkm->fiscalDateTime}\n" .
                "Время ККТ: {$kkm->deviceDateTime}\n" .
                "Время на сервере ККМ: {$kkm->serverDateTime}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
