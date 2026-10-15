<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки|Работа с картинками',
    'title' => 'Загрузить картинку',
    'sort' => 0,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate, string $filePath = ''): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);

        // Картинка загружается из файла (BMP/PNG). Путь берём из панели подключения
        // (поле «Картинка»); если не задан — создаём временный PNG для примера.
        $path = $filePath;
        if ($path === '' || !is_file($path)) {
            $pngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
            $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'skkm_demo.png';
            file_put_contents($path, base64_decode($pngBase64));
        }

        $kkm->pictureId = 'demo.png';
        $kkm->sendPicture($path);

        if ($kkm->ok)
            echo ("Картинка загружена: {$path}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
