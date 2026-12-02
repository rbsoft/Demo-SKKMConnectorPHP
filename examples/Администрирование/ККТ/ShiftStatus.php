<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Статус смены',
    'sort' => 8,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Запрашиваем краткий статус смены и очереди ОФД:
        if ($kkm->GetShiftStatus())
        {
            echo "Номер чека: {$kkm->CheckNumber}\n";
            echo "Номер смены: {$kkm->ShiftNumber}\n";
            echo "Состояние смены: {$kkm->ShiftState?->name}\n";
            echo "Количество непереданных документов: {$kkm->BacklogDocumentsCounter}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
