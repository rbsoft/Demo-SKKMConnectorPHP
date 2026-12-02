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
    'title' => 'Дробная маркировка',
    'sort' => 26,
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

        // Штучный маркированный товар: Quantity = 1 (упаковка с одним КМ),
        // частичная реализация — через FractionalQuantity (тег 1291), не через Quantity < 1.
        $row = $kkm->AddPosition(
            "Пачка сигарет",
            1, // количество предмета расчёта — одна маркированная упаковка
            900, // цена = МРЦ 900 ₽ из кода маркировки (тег 8005)
            900,
            TaxRate::Vat20, // ставка НДС 20%
            SignCalculationObject::MarkedWithCode, // признак предмета — товар с маркировкой с кодом (33)
            SignMethodCalculation::FullPayment, // полный расчёт
            MeasureOfQuantity::Piece); // мера количества — штуки
        // Дробное количество маркированного товара (тег 1291): 1 из 2 единиц в упаковке
        $row->FractionalQuantityNumerator = 1; // числитель (тег 1293) — сколько продаём
        $row->FractionalQuantityDenominator = 2; // знаменатель (тег 1294) — единиц в упаковке с этим КМ
        // Код марки в формате Base64
        $row->Cis_Base64 = "MDEwNDYyOTMwODg3NzA0NDIxRHprY1l0Mh04MDA1MDkwMDAwHTkzZEdWeg==";

        $kkm->Cash = 900; // сумма наличными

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
