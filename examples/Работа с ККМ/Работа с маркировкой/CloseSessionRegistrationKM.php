<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Закрыть сессию КМ',
    'sort' => 2,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Закрываем на ККТ сессию регистрации (проверки) кодов маркировки (КМ):
        if ($kkm->CloseSessionRegistrationKM())
            echo "Сессия регистрации КМ открыта\n";
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
