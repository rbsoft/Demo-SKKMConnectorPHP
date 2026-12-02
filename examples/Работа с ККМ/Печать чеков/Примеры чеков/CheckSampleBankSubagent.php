<?php

use RBSoftSkkm\Enums\AgentType;
use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\SignCalculationObject;
use RBSoftSkkm\Enums\SignMethodCalculation;
use RBSoftSkkm\Enums\TaxRate;
use RBSoftSkkm\Enums\TaxSystem;
use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Банковский субагент',
    'sort' => 17,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        string $cashierName,
        string $cashierVatin
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // ФИО кассира:
        $kkm->CashierName = $cashierName;
        // ИНН кассира (необязательно):
        $kkm->CashierVatin = $cashierVatin;
        // NewCheck — очищает предыдущий чек и задаёт тип операции, систему налогообложения
        // CheckType.Sale задаёт чеку тип операции «приход».
        // TaxSystem.Osn задаёт чеку систему налогообложения ОСН (общая).
        $kkm->NewCheck(CheckType::Sale, TaxSystem::Osn);

        // 1 — банковский платёжный субагент; признак на весь чек
        $kkm->AgentSign = AgentType::BankPaymentSubagent;
        $kkm->VendorDataName = "ООО Ромашка";
        $kkm->VendorDataPhones = [ "+79001234567" ];
        $kkm->VendorDataVatin = "7701234560";
        $kkm->PayingAgentOperation = "Приём платежей";
        $kkm->PayingAgentPhone = [ "+79001234567" ];
        $kkm->ReceivePaymentsOperatorPhone = [ "+79001234567" ];
        $kkm->MoneyTransferOperatorPhone = [ "+79001234567" ];
        $kkm->MoneyTransferOperatorName = "ООО Рога и копыта";
        $kkm->MoneyTransferOperatorAddress = "г. Москва, ул. Ленина, д. 1";
        $kkm->MoneyTransferOperatorVatin = "7701234560";

        $kkm->AddPosition(
            "Вода 1л.", 
            1, 
            61, 
            61, 
            TaxRate::None, // Без НДС
            SignCalculationObject::Goods,// предмет расчёт - товар 
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->Cash = 61;

        if ($kkm->PrintCheck())
        {

            echo "Идентификатор документа: {$kkm->DocId}\n";
            echo "Время операции: {$kkm->ServerTime->format('d.m.Y H:i:s')}\n";
            echo "Адрес сайта уполномоченного органа(ФНС) в сети «Интернет»: {$kkm->FnFnsUrl}\n";
            echo "Серийный номер фискального накопителя: {$kkm->FnSerialNumber}\n";
            echo "Регистрационный номер ККТ: {$kkm->RnNumber}\n";
            echo "Номер смены: {$kkm->ShiftNumber}\n";
            echo "Номер чека: {$kkm->CheckNumber}\n";
            echo "Дата и время документа по часам ФН: {$kkm->FiscalDatetime->format('d.m.Y H:i:s')}\n";
            echo "ФП чека: {$kkm->FiscalSign}\n";


        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
