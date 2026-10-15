<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Cashier;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки',
    'title' => 'Асинхронная печать нефискального документа',
    'sort' => 1,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->textForPrint =
            "[center,bold]РБ-Софт: Сервер ККМ\n" .
            "[center]Нефискальный документ\n" .
            "[line]\n" .
            "Обычная строка текста\n" .
            "[QR,center]https://www.rbsoft.ru\n" .
            "[center,small]Спасибо за покупку!";
        $kkm->printSlipAsync();

        if ($kkm->ok)
            echo ("Слип поставлен в очередь. docId={$kkm->documentId}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
