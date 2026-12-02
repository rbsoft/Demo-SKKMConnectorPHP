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
    'title' => 'Маркировка + отраслевой',
    'sort' => 27,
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

        // Пачка сигарет + отраслевой реквизит на позиции (не на чеке).
        $row = $kkm->AddPosition(
            "Пачка сигарет",
            1,
            150,
            150,
            TaxRate::Vat0, // ставка НДС 0%
            SignCalculationObject::MarkedWithCode, // признак предмета — товар с маркировкой с кодом (33)
            SignMethodCalculation::FullPayment, // полный расчёт
            MeasureOfQuantity::Piece); // мера количества — штуки
        // Код марки в формате Base64
        $row->Cis_Base64 = "MDQ2MDE2NTMwMzU4MjlIO2RWKWJGQUNWVWRHVno=";
        // Идентификатор ФОИВ (тег 1262)
        $row->IndustryAttributeIdentifierFoiv = "030";
        // Дата документа-основания
        $row->IndustryAttributeDocumentDate = "21.11.2023";
        // Номер документа-основания
        $row->IndustryAttributeDocumentNumber = "1944";
        // Значение отраслевого реквизита (тег 1265)
        $row->IndustryAttributeAttributeValue = "UUID=8f3a9d1c-7e2b-4a5f-9c8d-1e2f3a4b5c6d&Time=1746530733410";

        $kkm->Cash = 150; // сумма наличными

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
