<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Служебные',
    'title' => 'Текущая версия сервера',
    'sort' => 1,
    'run' => function (
        SkkmConnector $kkm
    ): SkkmConnector {

        // Запрашиваем текущую версию Сервера ККМ (имя ККТ не требуется):
        if ($kkm->GetVersion())
        {
            echo "Версия Сервера ККМ: {$kkm->ServerVersion}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
