<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки|Рекламные чеки',
    'title' => 'Удаление шаблона печати',
    'sort' => 2,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->templateName = 'name1221212121220';
        $kkm->deleteTemplate();

        if ($kkm->ok)
            echo ("Выполнено успешно.");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
