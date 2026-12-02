<?php

use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\CorrectionTypes;
use RBSoftSkkm\Enums\TaxSystem;
use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Корректировочные чеки|Корректировки ФФД 1.0.5',
    'title' => 'Асинхронная печать коррекции 1.0.5',
    'documentIdOptional' => true,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        string $cashierName,
        string $cashierVatin,
        string $documentId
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

        // Id документа для повторной печати (необязательно, задаётся после NewCheck): если чек
        // с таким DocId уже есть, сервер новый не создаст, а напечатает его повторно.
        if (strlen($documentId) > 0)
            // Идентификатор документа (DocId)
            $kkm->DocId = $documentId;

        // Основание коррекции (теги 1173–1177 ФФД 1.0.5):
        $kkm->CorrectionDataType = CorrectionTypes::OnOwn; // самостоятельно (без предписания ФНС); ByPrescription — по предписанию
        $kkm->CorrectionDataDate = new \DateTimeImmutable('2026-10-11 15:30:00'); // дата совершения корректируемого расчёта
        $kkm->CorrectionDataNumber = "0"; // номер предписания налогового органа; «0» — без предписания
        $kkm->AdditionalAttribute = "2474536032";

        $kkm->Cash = 100; // сумма наличными (итог коррекции)

        // Сумма НДС по ставке 20%. Остальные ставки: SumTaxNone, SumTax0, SumTax5, SumTax105,
        // SumTax7, SumTax107, SumTax10, SumTax110, SumTax18, SumTax118, SumTax120, SumTax22, SumTax122.
        // Позиции в чек коррекции ФФД 1.0.5 не передаются.
        $kkm->SumTax20 = 16.67;
        if ($kkm->PrintCheckCorrection105Async())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
