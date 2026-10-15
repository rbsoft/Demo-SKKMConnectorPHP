<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Cashier;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки',
    'title' => 'Печать нефискального документа',
    'sort' => 0,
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
        $kkm->printSlip();

        if ($kkm->ok) {
            $yesNo = static fn (bool $value): string => $value ? 'да' : 'нет';
            echo (
                "Слип напечатан.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Дата создания: {$kkm->checkDate}\n" .
                "Тип документа: {$kkm->checkTaskType->name}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Имя кассы: {$kkm->checkDeviceName}, пул: {$kkm->checkPoolId}, терминал: {$kkm->checkTerminalId}\n" .
                "Обработан успешно: {$yesNo($kkm->checkIsProcessed)}, код: {$kkm->checkResultCode} {$kkm->checkResultDescription}\n" .
                "Версия сервера ККМ: {$kkm->checkServerVersion}\n" .
                "Напечатано строк: " . count($kkm->printForm) . "\n");
            foreach ($kkm->printForm as $line) {
                $text = ($line->lineRight ?? '') === '' ? $line->line : "{$line->line} … {$line->lineRight}";
                echo ("  [{$line->type->name}] {$text}\n");
            }
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
