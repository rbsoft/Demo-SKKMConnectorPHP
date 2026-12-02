<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Печать чеков',
    'title' => 'Копия последнего чека',
    'sort' => 3,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Печатаем копию последнего закрытого фискального чека на этой ККТ:
        if ($kkm->PrintCheckCopyLast())
            echo "Копия последнего чека распечатана!\n";
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
