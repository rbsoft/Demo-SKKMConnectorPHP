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
    'title' => 'Коррекция прихода 1.2',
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

        // Основание коррекции для ФФД 1.2 (позиции в чеке обязательны):
        $kkm->CorrectionDataType = CorrectionTypes::OnOwn; // самостоятельно (без предписания ФНС); ByPrescription — по предписанию
        $kkm->CorrectionDataDate = new \DateTimeImmutable('2026-10-11'); // дата корректируемого расчёта
        $kkm->CorrectionDataNumber = "0"; // номер предписания
        $kkm->CorrectionDataDescription = "Коррекция выручки"; // содержание основания (текст для ФН)

        // Позиция чека коррекции — передаётся в ОФД вместе с суммой оплаты:
        $kkm->AddPosition("Коррекция", 1, 120, 120, TaxRate::None, // без НДС
            SignCalculationObject::Goods, // предмет расчёта — товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штуки

        $kkm->Cash = 120; // сумма наличными

        // Печатаем чек коррекции:
        if ($kkm->PrintCheckCorrection120())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
            echo "Время операции: {$kkm->ServerTime->format('d.m.Y H:i:s')}\n";
            echo "Адрес сайта уполномоченного органа (ФНС) в сети «Интернет»: {$kkm->FnFnsUrl}\n";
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
