<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AllUsersExport extends DefaultValueBinder implements FromArray, WithColumnFormatting, WithColumnWidths, WithCustomValueBinder
{
    private const TEXT_COLUMNS = ['D', 'L', 'N', 'O', 'P', 'Q'];

    public function __construct(
        private array $rows
    ) {}

    public function array(): array
    {
        return $this->rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 10,
            'C' => 25,
            'D' => 20,
            'E' => 24,
            'F' => 24,
            'G' => 26,
            'H' => 16,
            'I' => 16,
            'J' => 18,
            'K' => 42,
            'L' => 18,
            'M' => 30,
            'N' => 26,
            'O' => 20,
            'P' => 20,
            'Q' => 24,
            'R' => 18,
            'S' => 28,
            'T' => 18,
            'U' => 18,
            'V' => 18,
            'W' => 18,
        ];
    }

    public function columnFormats(): array
    {
        return array_fill_keys(self::TEXT_COLUMNS, NumberFormat::FORMAT_TEXT);
    }

    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (in_array($cell->getColumn(), self::TEXT_COLUMNS, true) && $value !== null) {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }
}
