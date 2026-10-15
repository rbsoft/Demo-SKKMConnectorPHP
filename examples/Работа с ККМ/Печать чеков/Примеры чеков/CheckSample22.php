<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\AgentType;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\MeasureOfQuantity;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Данные платёжного агента и поставщика в заголовке',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->setTaxType(TaxSystem::Osn);
        $kkm->newCheck(CheckType::Sale);
        $kkm->agentSign = AgentType::PaymentAgent;
        $kkm->payingAgentOperation = "Приём платежей";
        $kkm->payingAgentPhone = [ "+79001234567" ];
        $kkm->receivePaymentsOperatorPhone = [ "+79001234567" ];
        $kkm->vendorName = "ООО Ромашка";
        $kkm->vendorPhones = [ "+79001234567" ];
        $kkm->vendorVatin = "7701234560";
        $line1 = $kkm->addPosition("Услуга", 1, 90.0, TaxRate::None, signCalculationObject: SignCalculationObject::Service, signMethodCalculation: SignMethodCalculation::FullPayment);
        $line1->price = 90;
        $line1->taxSum = 0;
        $line1->measureOfQuantity = MeasureOfQuantity::Piece;
        $line1->agentSign = AgentType::PaymentAgent;
        $kkm->cash = 90;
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
