<?php

use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\SignCalculationObject;
use RBSoftSkkm\Enums\SignMethodCalculation;
use RBSoftSkkm\Enums\TaxRate;
use RBSoftSkkm\Enums\TaxSystem;
use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Все ставки НДС',
    'sort' => 10,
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

        $kkm->AddPosition(
            "Товар без НДС", 
            1, 
            10, 
            10, 
            TaxRate::None, // Без НДС 
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полная оплата
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 0%", 
            1, 
            10, 
            10, 
            TaxRate::Vat0, // НДС 0%
            SignCalculationObject::Goods, // предмет расчёта - товар 
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 5%", 
            1, 
            10, 
            10, 
            TaxRate::Vat5, // НДС 5%
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёт - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 5/105", 
            1, 
            10, 
            10, 
            TaxRate::Vat5_105, // Расчётная ставка 5/105
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 7%", 
            1, 
            10, 
            10, 
            TaxRate::Vat7, // НДС 7%
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 7/107", 
            1, 
            10, 
            10, 
            TaxRate::Vat7_107, // Расчётная ставка 7/107 
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 10%", 
            1, 
            10, 
            10, 
            TaxRate::Vat10, // НДС 10%
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 10/110", 
            1, 
            10, 
            10, 
            TaxRate::Vat10_110, // Расчётная ставка 10/110 
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 18%", 
            1, 
            10, 
            10, 
            TaxRate::Vat18, // НДС 18%
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 18/118", 
            1, 
            10, 
            10, 
            TaxRate::Vat18_118, // Расчётная ставка 18/118 
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 20%", 
            1, 
            10, 
            10, 
            TaxRate::Vat20, // НДС 20%
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 20/120", 
            1, 
            10, 
            10, 
            TaxRate::Vat20_120, // Расчётная ставка 20/120
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 22%", 
            1, 
            10, 
            10, 
            TaxRate::Vat22, // НДС 22%
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука
        $kkm->AddPosition(
            "Товар НДС 22/122", 
            1, 
            10, 
            10, 
            TaxRate::Vat22_122, // Расчётная ставка 22/122
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штука

        $kkm->Cash = 140; // 14 × 10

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
