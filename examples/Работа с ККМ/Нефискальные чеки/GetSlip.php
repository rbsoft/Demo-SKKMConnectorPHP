<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки',
    'title' => 'Получение нефискального документа',
    'sort' => 3,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->documentId = $documentId;
        $kkm->getSlip($documentId);

        if ($kkm->ok) {
            $yesNo = static fn (bool $value): string => $value ? 'да' : 'нет';
            echo (
                "Слип получен.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Дата создания: {$kkm->checkDate}\n" .
                "Тип документа: {$kkm->checkTaskType->name}\n" .
                "Номер ФД: {$kkm->checkNumber}, ФП: {$kkm->fiscalSign}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Имя кассы: {$kkm->checkDeviceName}, пул: {$kkm->checkPoolId}, терминал: {$kkm->checkTerminalId}\n" .
                "Обработан успешно: {$yesNo($kkm->checkIsProcessed)}, код: {$kkm->checkResultCode} {$kkm->checkResultDescription}\n" .
                "Версия сервера ККМ: {$kkm->checkServerVersion}\n" .
                "Строк печатной формы: " . count($kkm->printForm) . "\n");
            foreach ($kkm->printForm as $line) {
                $text = ($line->lineRight ?? '') === '' ? $line->line : "{$line->line} … {$line->lineRight}";
                echo ("  [{$line->type->name}] {$text}\n");
            }
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
