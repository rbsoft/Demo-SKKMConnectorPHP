<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Служебные',
    'title' => 'Проверка доступности сервера',
    'sort' => 0,
    'run' => function (
        SkkmConnector $kkm
    ): SkkmConnector {

        // Проверяем доступность Сервера ККМ по адресу, заданному при подключении (имя ККТ не требуется):
        if ($kkm->Ping())
        {
            echo "Название продукта: {$kkm->Product}\n";
            echo "Версия Сервера ККМ: {$kkm->ServerVersion}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
