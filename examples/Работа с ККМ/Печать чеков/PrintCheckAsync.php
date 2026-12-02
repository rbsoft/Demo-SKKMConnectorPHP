<?php

use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\SignCalculationObject;
use RBSoftSkkm\Enums\SignMethodCalculation;
use RBSoftSkkm\Enums\TaxRate;
use RBSoftSkkm\Enums\TaxSystem;
use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Печать чеков',
    'title' => 'Асинхронная печать чека',
    'sort' => 1,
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
        // TaxSystem.Envd задаёт чеку систему налогообложения ЕНВД.
        $kkm->NewCheck(CheckType::Sale, TaxSystem::Envd);
        $kkm->IsElectronically = false;

        // Данные покупателя — для электронного чека и передачи в ОФД:
        $kkm->CustomerInfo = "ООО 'Рога и Копыта'";
        $kkm->CustomerVatin = "500100732259"; // ИНН покупателя
        $kkm->CustomerEmail = "kuznicov@mail.ru"; // e-mail для отправки чека

        // Первая позиция — услуга с НДС 0%:
        $line1 = $kkm->AddPosition("Бутылка с водой 1л.", 1, 30, 30, TaxRate::Vat0, // ставка НДС 0%
            SignCalculationObject::Service, // предмет расчёта — услуга
            SignMethodCalculation::FullPayment); // способ расчёта — полный расчёт
        $line1->DiscountSum = 0; // скидка уменьшает сумму строки; 0 — без скидки
        $line1->Department = 1; // отдел (секция) на ККТ
        $line1->TaxSum = 0; // сумма НДС по строке
        // Вторая позиция — товар с НДС 20%, мера — штуки:
        $line2 = $kkm->AddPosition("Бутылка с крышкой (пустая) 4л.", 1, 30, 30, TaxRate::Vat20, // ставка НДС 20%
            SignCalculationObject::Goods, // предмет расчёта — товар
            SignMethodCalculation::FullPayment, // способ расчёта — полный расчёт
            MeasureOfQuantity::Piece); // мера — штуки
        $line2->DiscountSum = 0; // скидка уменьшает сумму строки; 0 — без скидки
        $line2->Department = 1; // отдел (секция) на ККТ
        $line2->TaxSum = 5; // сумма НДС по строке
        $kkm->Cash = 30; // сумма наличными
        if ($kkm->PrintCheckAsync())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
