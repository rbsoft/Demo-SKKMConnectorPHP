<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Общие счётчики',
    'sort' => 13,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Запрашиваем необнуляемые (накопительные) счётчики ККТ:
        if ($kkm->GetOverall())
        {
            echo "Не обнуляемая сумма: {$kkm->NonZeroSum}\n";
            echo "Сумма наличных в денежном ящике: {$kkm->CashAmount}\n";
            foreach ($kkm->Counter as $counter)
                echo "Операция: {$counter->Operation} кол-во: {$counter->Count} сумма: {$counter->Sum} корр. кол-во: {$counter->SalesCorrectionCount} корр. сумма: {$counter->SalesCorrectionSum} наличные: {$counter->Cash} безнал: {$counter->Electronically} аванс: {$counter->Prepaid} кредит: {$counter->Credit} бартер: {$counter->Barter} скидка сумма: {$counter->DiscountSum} скидка кол-во: {$counter->DiscountCount} надбавка сумма: {$counter->AddingSum} надбавка кол-во: {$counter->AddingCount}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
