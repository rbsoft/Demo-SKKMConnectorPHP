<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки',
    'title' => 'Асинхронная печать нефискального документа',
    'sort' => 1,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;

        // Текст слипа целиком — строки нефискальной ленты с разметкой [center], [bold], [QR], [line]:
        // Префикс в начале строки задаёт оформление: [center] — по центру, [bold] — жирный, [small] — мелкий шрифт,
        // [QR] — QR-код, [line] — разделительная линия вместо текста; префиксы можно объединять через запятую.
        // Многострочный текст коннектор сам разбивает на строки по символу переноса \n.
        $kkm->Text =
            "[center,bold]РБ-Софт: Сервер ККМ\n" .
            "[center]Нефискальный документ\n" .
            "[line]\n" .
            "Обычная строка текста\n" .
            "[QR,center]https://www.rbsoft.ru\n" .
            "[center,small]Спасибо за покупку!";
        // PrintSlipAsync — асинхронная печать нефискального документа (слипа) на ККТ.
        if ($kkm->PrintSlipAsync())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
