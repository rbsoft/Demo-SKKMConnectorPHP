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
    'title' => 'Агент в позиции',
    'sort' => 23,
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
        // Добавляем позицию в чек (агент и поставщик задаются ниже по строке, не в заголовке):
        $line1 = $kkm->AddPosition("Вода 1л.",
            1,
            65,
            65,
            TaxRate::None, // без НДС
            SignCalculationObject::Goods, // предмет расчёта — товар
            SignMethodCalculation::FullPayment, // полный расчёт
            MeasureOfQuantity::Piece); // штуки
        // Агент в позиции (реквизиты агента по строке, не в заголовке чека):
        $line1->SignSubjectCalculationAgent = AgentType::Agent; // признак агента по строке
        $line1->PayingAgentOperation = "Приём платежей"; // наименование операции агента
        $line1->PayingAgentPhone = [ "+79001234567" ]; // телефон платёжного агента
        $line1->ReceivePaymentsOperatorPhone = [ "+79001234567" ]; // телефон оператора по приёму платежей
        // Поставщик в позиции
        $line1->VendorDataName = "ООО Ромашка"; // наименование поставщика
        $line1->VendorDataPhones = [ "+79001234567" ]; // телефон поставщика
        $line1->VendorDataVatin = "7701234560"; // ИНН поставщика
        $kkm->Cash = 65; // сумма наличными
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
