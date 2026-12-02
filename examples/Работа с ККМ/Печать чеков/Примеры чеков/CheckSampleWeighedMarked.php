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
    'title' => 'Сыр по весу',
    'sort' => 25,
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

        // Весовой маркированный товар: Quantity в кг, мера — килограмм (тег 2108 = 11).
        // FractionalQuantity не нужен — частичное выбытие штучной упаковки здесь не применяется.
        $row = $kkm->AddPosition(
            "Сыр",
            0.353, // количество — 0,353 кг (тег 1023)
            900, // цена за кг = МРЦ 900 ₽ из кода маркировки
            317.7,
            TaxRate::Vat0, // ставка НДС 0%
            SignCalculationObject::MarkedWithCode, // предмет расчёт - товар с маркировкой с кодом (33)
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Kilogram); // мера количества — килограмм
        // Код марки в формате Base64
        $row->Cis_Base64 = "MDEwNDYxMDEzNjI4MDU3MTIxJTc5OERNJR04MDA1MDkwMDAwHTkzZEdWeg==";

        $kkm->Cash = 317.7; // сумма наличными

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
