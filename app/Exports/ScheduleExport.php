<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ScheduleExport implements FromArray, WithEvents
{
    public function __construct(
        private array $rows,
        private int $dayCount
    ) {}

    public function array(): array
    {
        return $this->rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                if ($this->dayCount === 0) {
                    return;
                }

                $lastColumn = Coordinate::stringFromColumnIndex($this->dayCount + 3);

                if ($this->dayCount > 1) {
                    $event->sheet->mergeCells('D3:' . $lastColumn . '3');
                }

                $event->sheet->getDelegate()
                    ->getStyle('D3:' . $lastColumn . '3')
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}
