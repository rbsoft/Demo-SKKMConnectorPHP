<?php

use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\CorrectionTypes;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\SignCalculationObject;
use RBSoftSkkm\Enums\SignMethodCalculation;
use RBSoftSkkm\Enums\TaxRate;
use RBSoftSkkm\Enums\TaxSystem;
use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Корректировочные чеки|Корректировки ФФД 1.2',
    'title' => 'Асинхронная печать коррекции 1.2',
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
        // ИНН кассира:
        $kkm->CashierVatin = $cashierVatin;
        // NewCheck — очищает предыдущий чек и задаёт тип операции, систему налогообложения
        // CheckType.CorrectionSale задаёт чеку тип операции «коррекция прихода».
        // TaxSystem.Osn задаёт чеку систему налогообложения ОСН (общая).
        $kkm->NewCheck(CheckType::CorrectionSale, TaxSystem::Osn);

        // Основание коррекции для ФФД 1.2:
        $kkm->CorrectionDataType = CorrectionTypes::OnOwn; // самостоятельно (без предписания ФНС); ByPrescription — по предписанию
        $kkm->CorrectionDataDate = new \DateTimeImmutable('2026-10-11'); // дата корректируемого расчёта
        $kkm->CorrectionDataNumber = "0"; // номер предписания; «0» — без предписания ФНС
        $kkm->CorrectionDataDescription = "Коррекция выручки"; // содержание основания

        $kkm->AddPosition("Коррекция", 1, 120, 120, TaxRate::None, // без НДС
            SignCalculationObject::Goods, // предмет расчёта — товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штуки

        $kkm->Cash = 120; // сумма наличными
        if ($kkm->PrintCheckCorrection120Async())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
