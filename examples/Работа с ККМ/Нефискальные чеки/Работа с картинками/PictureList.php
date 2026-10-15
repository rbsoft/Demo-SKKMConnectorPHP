<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки|Работа с картинками',
    'title' => 'Список картинок',
    'sort' => 2,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getPictureList();

        if ($kkm->ok) {
            $yesNo = static fn (?bool $value): string => $value === null ? '' : ($value ? 'да' : 'нет');
            echo ("Картинок: " . count($kkm->pictures) . "\n");
            foreach ($kkm->pictures as $p)
                echo (
                    "  {$p->pictureName} ({$p->width}x{$p->height}), выравнивание={$p->alignment->name}, " .
                    "строки {$p->startLineNumber}–{$p->endLineNumber}, загружена={$yesNo($p->isUploaded)}, перезапись={$yesNo($p->override)}\n");
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
