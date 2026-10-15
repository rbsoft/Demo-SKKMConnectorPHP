<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки|Рекламные чеки',
    'title' => 'Получение шаблона печати',
    'sort' => 4,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->templateName = 'Template32';
        $kkm->getTemplate($kkm->templateName);

        if ($kkm->ok) {
            $yesNo = static fn (bool $value): string => $value ? 'да' : 'нет';
            echo ("Шаблон: {$kkm->printTemplateName}, тип={$kkm->printTemplateType->name}, строк={$kkm->printTemplateLineCount}\n");
            foreach ($kkm->templateLines as $line) {
                $text = ($line->lineRight ?? '') === '' ? $line->line : "{$line->line} | {$line->lineRight}";
                $barcodeType = $line->barcodeType instanceof UnitEnum ? $line->barcodeType->name : $line->barcodeType;
                echo (
                    "  [{$line->type->name}] {$text} (шрифт={$line->font->name}, выравнивание={$line->alignment->name}, " .
                    "ширина={$line->width}, масштаб={$line->scale}, перенос={$yesNo($line->wrap)})\n");
                if ($line->barcodeType !== null)
                    echo ("    штрихкод: {$barcodeType}, {$line->barcodeValue}, высота={$line->barcodeHeight}, ширина штриха={$line->barcodeBarWidth}\n");
                if ($line->pictureName !== null || $line->pictureWidth > 0)
                    echo ("    картинка: {$line->pictureName} ({$line->pictureWidth}x{$line->pictureHeight})\n");
            }
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
