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
    'title' => 'Штучная маркировка',
    'sort' => 24,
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
        // CheckType.Sale — приход.
        // TaxSystem.Osn — ОСН (общая).
        $kkm->NewCheck(CheckType::Sale, TaxSystem::Osn);

        $row = $kkm->AddPosition(
            "Пачка сигарет",
            1,
            1770, // цена = МРЦ 1770 ₽ из кода маркировки (тег 8005)
            1770,
            TaxRate::Vat0, // ставка НДС 0%
            SignCalculationObject::MarkedWithCode, // предмет расчёта - товар с маркировкой с кодом (33)
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штуки
        // Код марки в формате Base64
        $row->Cis_Base64 = "MDEwNDYyOTMwODg3NzA0NDIxRHprY1dxUx04MDA1MTc3MDAwHTkzZEdWeg==";
        $row->GTIN = "04629308877044"; // GTIN
        $row->StampType = "05"; // тип маркировки

        $kkm->Cash = 1770; // сумма наличными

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
