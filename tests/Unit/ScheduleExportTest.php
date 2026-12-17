<?php

use App\Exports\ScheduleExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

uses(TestCase::class);

it('exports the schedule month heading, days, and employee shifts', function () {
    $rows = [
        ['Dicetak oleh', 'Pada', 'Laporan ini merupakan jadwal yang seharusnya'],
        ['Admin', '08-12-2026'],
        ['', '', '', '2026-12'],
        ['Divisi', 'Jabatan', 'Nama', 1, 2, 3],
        ['Kitchen', 'Head', 'user 1', 'Full time Morning', 'Off', 'Full time Morning'],
    ];
    $xlsx = Excel::raw(new ScheduleExport($rows, 3), ExcelWriter::XLSX);
    $path = tempnam(sys_get_temp_dir(), 'schedule-xlsx-');

    try {
        file_put_contents($path, $xlsx);
        $sheet = IOFactory::load($path)->getActiveSheet();

        expect($sheet->getCell('A1')->getValue())->toBe('Dicetak oleh')
            ->and($sheet->getCell('D3')->getValue())->toBe('2026-12')
            ->and($sheet->getCell('D4')->getValue())->toBe(1)
            ->and($sheet->getCell('F4')->getValue())->toBe(3)
            ->and($sheet->getCell('A5')->getValue())->toBe('Kitchen')
            ->and($sheet->getCell('D5')->getValue())->toBe('Full time Morning')
            ->and($sheet->getCell('E5')->getValue())->toBe('Off')
            ->and($sheet->getMergeCells())->toContain('D3:F3');
    } finally {
        unlink($path);
    }
});
