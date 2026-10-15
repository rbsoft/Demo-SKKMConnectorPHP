<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки|Рекламные чеки',
    'title' => 'Список шаблонов печати',
    'sort' => 3,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->getTemplateList();

        if ($kkm->ok) {
            echo ("Шаблонов печати: " . count($kkm->templates) . "\n");
            foreach ($kkm->templates as $name)
                echo ("  {$name}\n");
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
