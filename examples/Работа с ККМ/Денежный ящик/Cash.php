<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Денежный ящик',
    'title' => 'Остаток в ящике',
    'sort' => 1,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Запрашиваем остаток наличных в денежном ящике:
        if ($kkm->GetCash())
        {
            echo "Остаток наличных в денежном ящике: {$kkm->CashBalance}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
