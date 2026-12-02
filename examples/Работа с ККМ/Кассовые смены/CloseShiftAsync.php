<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'Асинхронное закрытие смены',
    'sort' => 5,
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
        // Асинхронное закрытие смены
        if ($kkm->CloseShiftAsync())
            echo "Идентификатор документа: {$kkm->DocId}\n";
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
