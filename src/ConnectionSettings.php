<?php

declare(strict_types=1);

namespace Skkm\Demo;

use DateTimeImmutable;
use RBSoftSkkm\Enums\KmConfirmationType;
use RBSoftSkkm\Enums\MarkingPlannedStatus;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\SkkmConnector;

/**
 * Значения полей панели подключения (не сам коннектор).
 */
final class ConnectionSettings
{
    private const DATE_FORMATS = ['!d.m.Y', '!Y-m-d', '!j.n.Y'];

    public string $address = '';
    public string $token = '';
    public string $device = '';
    public string $cashier = '';
    public string $cashierVatin = '';
    public string $documentId = '';
    public string $filePath = '';
    public string $fromText = '';
    public string $toText = '';
    public string $pool = '';
    public string $checkNumberText = '';
    public string $cashAmountText = '';
    public string $guid = '';
    public KmConfirmationType $confirmationType = KmConfirmationType::Included;
    public string $codes = '';
    public ?DateTimeImmutable $from = null;
    public ?DateTimeImmutable $to = null;
    public int $checkNumber = 0;
    public float $cashAmount = 0.0;
    public string $shiftNumberText = '';
    public string $markingCode = '';
    public string $markingQuantityText = '';
    public MeasureOfQuantity $measureOfQuantity = MeasureOfQuantity::Piece;
    public string $fractionalNumeratorText = '';
    public string $fractionalDenominatorText = '';
    public MarkingPlannedStatus $plannedStatus = MarkingPlannedStatus::Sold;
    public bool $notSendToServer = false;
    public bool $waitForResult = true;
    public int $shiftNumber = 0;
    /** null — isProcessed не передавать. */
    public ?bool $isProcessed = null;
    public float $markingQuantity = 1.0;
    public int $fractionalQuantityNumerator = 0;
    public int $fractionalQuantityDenominator = 0;

    /** @param array<string,mixed> $body */
    public static function fromRequest(array $body): self
    {
        $text = static fn (string $key): string => trim((string) ($body[$key] ?? ''));
        $s = new self();
        $s->address = $text('address');
        $s->token = $text('token');
        $s->device = $text('device');
        $s->cashier = $text('cashier');
        $s->cashierVatin = $text('cashierVatin');
        $s->documentId = $text('documentId');
        $s->filePath = $text('filePath');
        $s->fromText = $text('from');
        $s->toText = $text('to');
        $s->pool = $text('pool');
        $s->checkNumberText = $text('checkNumber');
        $s->cashAmountText = $text('cashAmount');
        $s->guid = $text('guid');
        $s->confirmationType = KmConfirmationType::tryFrom((int) ($body['confirmationType'] ?? 0))
            ?? KmConfirmationType::Included;
        $s->codes = $text('codes');
        $s->shiftNumberText = $text('shiftNumber');
        $rawProcessed = $body['isProcessed'] ?? null;
        if ($rawProcessed === true || $rawProcessed === false) {
            $s->isProcessed = $rawProcessed;
        } elseif (is_string($rawProcessed) && $rawProcessed !== '') {
            $s->isProcessed = filter_var($rawProcessed, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        } else {
            $s->isProcessed = null;
        }
        $s->markingCode = $text('markingCode');
        $s->markingQuantityText = $text('markingQuantity');
        $s->measureOfQuantity = MeasureOfQuantity::tryFrom((int) ($body['measureOfQuantity'] ?? 0))
            ?? MeasureOfQuantity::Piece;
        $s->fractionalNumeratorText = $text('fractionalNumerator');
        $s->fractionalDenominatorText = $text('fractionalDenominator');
        $s->plannedStatus = MarkingPlannedStatus::tryFrom((int) ($body['plannedStatus'] ?? 1))
            ?? MarkingPlannedStatus::Sold;
        $s->notSendToServer = filter_var($body['notSendToServer'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $s->waitForResult = filter_var($body['waitForResult'] ?? true, FILTER_VALIDATE_BOOLEAN);

        return $s;
    }

    /** Проверяет поля, которые использует запрос, и разбирает числа и даты. */
    public function tryRead(ExampleItem $item, ?string &$error): bool
    {
        if ($this->address === '') {
            $error = 'Укажите адрес сервера ККМ (хост:порт).';

            return false;
        }

        if ($item->uses('documentId') && !$item->documentIdOptional && $this->documentId === '') {
            $error = 'Укажите Id документа.';

            return false;
        }
        if ($item->uses('filePath') && $this->filePath === '') {
            $error = 'Укажите путь к файлу картинки (BMP/PNG).';

            return false;
        }
        if ($item->uses('pool') && $this->pool === '') {
            $error = 'Укажите имя пула.';

            return false;
        }

        $this->checkNumber = 0;
        if ($item->uses('checkNumber')) {
            if (!ctype_digit($this->checkNumberText) || (int) $this->checkNumberText <= 0) {
                $error = 'Укажите номер фискального документа — целое число больше 0.';

                return false;
            }
            $this->checkNumber = (int) $this->checkNumberText;
        }

        $this->cashAmount = 0.0;
        if ($item->uses('cashAmount') && $this->cashAmountText !== '') {
            $text = str_replace([' ', ','], ['', '.'], $this->cashAmountText);
            if (!is_numeric($text)) {
                $error = 'Сумма должна быть числом, напр. 1000 или 150,50.';

                return false;
            }
            $this->cashAmount = (float) $text;
        }

        if ($item->uses('guid') && !$item->guidOptional && $this->guid === '') {
            $error = 'Укажите Guid из проверки кода маркировки (RequestKM).';

            return false;
        }

        // shift необязателен для списков: пусто — не передаём.
        $this->shiftNumber = 0;
        if ($item->uses('shiftNumber') && $this->shiftNumberText !== '') {
            if (!ctype_digit($this->shiftNumberText) || (int) $this->shiftNumberText <= 0) {
                $error = 'Номер смены — целое число больше 0 (или пусто, чтобы не фильтровать).';

                return false;
            }
            $this->shiftNumber = (int) $this->shiftNumberText;
        }

        $this->markingQuantity = 1.0;
        if ($item->uses('markingQuantity') && $this->markingQuantityText !== '') {
            $text = str_replace([' ', ','], ['', '.'], $this->markingQuantityText);
            if (!is_numeric($text)) {
                $error = 'Количество должно быть числом, напр. 1 или 0,5.';

                return false;
            }
            $this->markingQuantity = (float) $text;
        }

        $this->fractionalQuantityNumerator = 0;
        $this->fractionalQuantityDenominator = 0;
        if ($item->uses('fractionalQuantityNumerator') || $item->uses('fractionalQuantityDenominator')) {
            if (!$this->optionalInt($this->fractionalNumeratorText, $num)
                || !$this->optionalInt($this->fractionalDenominatorText, $den)) {
                $error = 'Числитель и знаменатель дробного количества — целые числа от 0 (или пусто).';

                return false;
            }
            $this->fractionalQuantityNumerator = $num;
            $this->fractionalQuantityDenominator = $den;
        }

        // from/to независимо необязательны: пусто — параметр не уходит.
        $this->from = null;
        $this->to = null;
        if ($item->uses('fromDate') || $item->uses('toDate')) {
            if (!$this->parseOptionalDate($this->fromText, 'с', $from, $error)) {
                return false;
            }
            if (!$this->parseOptionalDate($this->toText, 'по', $to, $error)) {
                return false;
            }
            if ($from !== null && $to !== null && $from > $to) {
                $error = 'Дата «с» позже даты «по».';

                return false;
            }
            $this->from = $from;
            $this->to = $to;
        }

        $error = null;

        return true;
    }

    /** Подставляет параметры панели в пример и в коннектор. */
    public function applyTo(Sample $sample, SkkmConnector $connector): void
    {
        $connector->Clear();
        $connector->Address = $this->address;
        $connector->Token = $this->token;
        $connector->FromDate = $this->from;
        $connector->ToDate = $this->to;
        $connector->IsProcessed = $this->isProcessed;

        $sample->connector = $connector;
        $sample->deviceName = $this->device;
        $sample->cashierName = $this->cashier;
        $sample->cashierVatin = $this->cashierVatin;
        $sample->documentId = $this->documentId;
        $sample->filePath = $this->filePath;
        $sample->pool = $this->pool;
        $sample->checkNumber = $this->checkNumber;
        $sample->cashAmount = $this->cashAmount;
        $sample->guid = $this->guid;
        $sample->confirmationType = $this->confirmationType;
        $sample->codes = $this->codes;
        $sample->shiftNumber = $this->shiftNumber;
        $sample->isProcessed = $this->isProcessed;
        $sample->markingCode = $this->markingCode;
        $sample->markingQuantity = $this->markingQuantity;
        $sample->measureOfQuantity = $this->measureOfQuantity;
        $sample->fractionalQuantityNumerator = $this->fractionalQuantityNumerator;
        $sample->fractionalQuantityDenominator = $this->fractionalQuantityDenominator;
        $sample->plannedStatus = $this->plannedStatus;
        $sample->notSendToServer = $this->notSendToServer;
        $sample->waitForResult = $this->waitForResult;
        $sample->fromDate = $this->from;
        $sample->toDate = $this->to;
    }

    private function optionalInt(string $text, ?int &$value): bool
    {
        $value = 0;
        if ($text === '') {
            return true;
        }
        if (!ctype_digit($text)) {
            return false;
        }
        $value = (int) $text;

        return $value >= 0;
    }

    /** Пустая строка — null (параметр не уйдёт в запрос). */
    private function parseOptionalDate(
        string $text,
        string $label,
        ?DateTimeImmutable &$date,
        ?string &$error,
    ): bool {
        if ($text === '') {
            $date = null;
            $error = null;

            return true;
        }
        foreach (self::DATE_FORMATS as $format) {
            $parsed = DateTimeImmutable::createFromFormat($format, $text);
            if ($parsed !== false) {
                $date = $parsed;
                $error = null;

                return true;
            }
        }
        $error = "Укажите дату «{$label}» в формате дд.мм.гггг (или оставьте пустым).";

        return false;
    }
}
