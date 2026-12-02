<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Ширина строки',
    'sort' => 6,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Запрашиваем максимальную ширину строки чека ККТ:
        if ($kkm->GetLineLength())
        {
            echo "Ширина строки в символах: {$kkm->DeviceLineLength}\n";
            echo "Ширина строки в пикселях: {$kkm->DeviceLineLengthPixels}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
