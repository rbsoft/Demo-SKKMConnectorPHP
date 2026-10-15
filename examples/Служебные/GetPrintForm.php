<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Служебные',
    'title' => 'Печатная форма чека',
    'sort' => 3,
    'needDocumentId' => true,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getPrintForm($documentId);

        if ($kkm->ok) {
            $yesNo = static fn (bool $value): string => $value ? 'да' : 'нет';
            echo ("Строк печатной формы: " . count($kkm->printForm) . "\n");
            $index = 0;
            foreach ($kkm->printForm as $line) {
                $index++;
                $barcodeType = $line->barcodeType instanceof UnitEnum ? $line->barcodeType->name : $line->barcodeType;
                echo (
                    "  #{$index} [{$line->type->name}] выравнивание={$line->alignment->name}, шрифт={$line->font->name} (задан={$yesNo($line->isFontSpecified)}), " .
                    "ширина={$line->width}, масштаб={$line->scale}%, перенос={$yesNo($line->wrap)}, из шаблона={$yesNo($line->isCreateFromTemplate)}\n");

                if (($line->line ?? '') !== '' || ($line->lineRight ?? '') !== '')
                    echo ("      слева: \"{$line->line}\" | справа: \"{$line->lineRight}\"\n");

                if ($line->separatorLineStyle !== null)
                    echo ("      разделитель: стиль={$line->separatorLineStyle->name}\n");

                if ($line->barcodeType !== null) {
                    $picture = ($line->barcodePictureBase64 ?? '') === '' ? 'нет' : strlen($line->barcodePictureBase64) . ' симв.';
                    echo (
                        "      штрихкод: тип={$barcodeType}, значение=\"{$line->barcodeValue}\", " .
                        "подпись={$line->barcodePrintText?->name}, высота={$line->barcodeHeight}, ширина штриха={$line->barcodeBarWidth}, " .
                        "картинка(Base64)={$picture}\n");
                    foreach ($line->barcodeLines as $barcodeLine)
                        echo ("        {$barcodeLine}\n");
                }
            }
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
