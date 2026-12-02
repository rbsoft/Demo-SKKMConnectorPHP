<?php

declare(strict_types=1);

namespace Skkm\Demo;

use DateTimeImmutable;
use RBSoftSkkm\Enums\KmConfirmationType;
use RBSoftSkkm\Enums\MarkingPlannedStatus;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\SkkmConnector;

/**
 * Хост, порт и токен подставляются в сессию; имя кассы и кассир — в тело запроса в коде примера.
 */
final class Sample
{
    public SkkmConnector $connector;

    public string $deviceName = '';
    public string $cashierName = '';
    public string $cashierVatin = '';
    public string $documentId = '';

    /** Начало периода (from) из панели. null — from в запрос не уходит. */
    public ?DateTimeImmutable $fromDate = null;

    /** Конец периода (to) из панели. null — to в запрос не уходит. */
    public ?DateTimeImmutable $toDate = null;

    public string $filePath = '';
    public string $pool = '';
    public int $checkNumber = 0;
    public float $cashAmount = 0.0;
    public string $guid = '';
    public KmConfirmationType $confirmationType = KmConfirmationType::Included;
    public string $codes = '';

    /** Номер смены из панели. 0 — shift в запрос не уходит. */
    public int $shiftNumber = 0;

    /** Фильтр isProcessed из панели. null — параметр не уходит. */
    public ?bool $isProcessed = null;

    public string $markingCode = '';
    public float $markingQuantity = 1.0;
    public MeasureOfQuantity $measureOfQuantity = MeasureOfQuantity::Piece;
    public int $fractionalQuantityNumerator = 0;
    public int $fractionalQuantityDenominator = 0;
    public MarkingPlannedStatus $plannedStatus = MarkingPlannedStatus::Sold;
    public bool $notSendToServer = false;
    public bool $waitForResult = true;

    public function __construct()
    {
        $this->connector = Connector::instance();
    }
}
