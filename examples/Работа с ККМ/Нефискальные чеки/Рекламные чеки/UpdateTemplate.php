<?php

declare(strict_types=1);

use Skkm\Connector\Dto\Enums\BarcodePrintText;
use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Dto\Enums\LineStyle;
use Skkm\Connector\Dto\Enums\PrintAlignment;
use Skkm\Connector\Dto\Enums\PrintFont;
use Skkm\Connector\Dto\Enums\PrintTemplateType;
use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки|Рекламные чеки',
    'title' => 'Редактирование шаблона печати',
    'sort' => 1,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->newTemplate('name120', PrintTemplateType::Advertisement);
        $kkm->addText('Текс222т', PrintFont::H1, PrintAlignment::Center);
        $kkm->addTextColumns('Сумма', '1 250,00');
        $kkm->addSeparatorLine(LineStyle::Solid);
        $kkm->addBarcode(BarcodeType::QR, 'https://www.rbsoft.ru/', PrintAlignment::Center, 30, 6, BarcodePrintText::None);
        $kkm->updateTemplate();

        if ($kkm->ok)
            echo ("Шаблон обновлён: {$kkm->templateName}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
