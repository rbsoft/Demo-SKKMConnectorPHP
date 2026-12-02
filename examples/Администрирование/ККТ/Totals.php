<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Итоги смены',
    'sort' => 9,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Запрашиваем счётчики за смену:
        if ($kkm->GetTotals())
        {
            echo "Имя устройства: {$kkm->ShiftNumber}\n";            echo "Сумма наличных в денежном ящике: {$kkm->CashBalance}\n";
            echo "Сумма внесений: {$kkm->ShiftIncomeSum}\n";
            echo "Кол-во внесений: {$kkm->ShiftIncomeCount}\n";
            echo "Сумма выемок: {$kkm->ShiftOutcomeSum}\n";
            echo "Кол-во выемок: {$kkm->ShiftOutcomeCount}\n";
            foreach ($kkm->Counter as $counter)
                echo "Операция: {$counter->Operation} кол-во: {$counter->Count} сумма: {$counter->Sum} корр. кол-во: {$counter->SalesCorrectionCount} корр. сумма: {$counter->SalesCorrectionSum} наличные: {$counter->Cash} безнал: {$counter->Electronically} аванс: {$counter->Prepaid} кредит: {$counter->Credit} бартер: {$counter->Barter} скидка сумма: {$counter->DiscountSum} скидка кол-во: {$counter->DiscountCount} надбавка сумма: {$counter->AddingSum} надбавка кол-во: {$counter->AddingCount}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
