<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PresenceTemplateExport implements FromArray, WithColumnWidths, WithEvents
{
    public function __construct(
        private array $rows,
        private int $dayCount
    ) {}

    public function array(): array
    {
        return $this->rows;
    }

    public function columnWidths(): array
    {
        $widths = [
            'A' => 8,
            'B' => 22,
            'C' => 25,
            'D' => 28,
            'E' => 14,
        ];

        for ($day = 0; $day < $this->dayCount; $day++) {
            $widths[Coordinate::stringFromColumnIndex(6 + ($day * 2))] = 9;
            $widths[Coordinate::stringFromColumnIndex(7 + ($day * 2))] = 9;
        }

        return $widths;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                if ($this->dayCount === 0) {
                    return;
                }

                $sheet = $event->sheet->getDelegate();
                $lastColumn = Coordinate::stringFromColumnIndex(5 + ($this->dayCount * 2));
                $sheet->mergeCells('F1:' . $lastColumn . '1');

                for ($day = 0; $day < $this->dayCount; $day++) {
                    $firstColumn = Coordinate::stringFromColumnIndex(6 + ($day * 2));
                    $secondColumn = Coordinate::stringFromColumnIndex(7 + ($day * 2));
                    $sheet->mergeCells($firstColumn . '2:' . $secondColumn . '2');
                }

                $sheet->getStyle('A1:' . $lastColumn . '3')
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getStyle('F1:' . $lastColumn . '3')
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A1:' . $lastColumn . '3')
                    ->getFont()
                    ->setBold(true);
                $sheet->freezePane('F4');
            },
        ];
    }
}
