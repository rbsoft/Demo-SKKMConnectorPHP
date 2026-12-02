<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Денежный ящик',
    'title' => 'Асинхронное внесение наличных',
    'sort' => 3,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        string $cashierName,
        string $cashierVatin,
        float $cashAmount
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // ФИО кассира:
        $kkm->CashierName = $cashierName;
        // ИНН кассира:
        $kkm->CashierVatin = $cashierVatin;
        // Сумма внесения наличных в денежный ящик (руб.):
        $kkm->CashAmount = $cashAmount;
        if ($kkm->CashInAsync())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
