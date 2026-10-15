<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки|Работа с картинками',
    'title' => 'Получение изображения',
    'sort' => 1,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->pictureId = 'demo.bmp';
        $kkm->getPicture($kkm->pictureId);

        if ($kkm->ok)
            echo (
                "Картинка получена.\n" .
                "Имя: {$kkm->pictureId}\n" .
                "Размер Base64: " . strlen($kkm->pictureBase64Result) . " симв.\n" .
                "Base64: {$kkm->pictureBase64Result}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
