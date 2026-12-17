<?php

use App\Exports\PresenceTemplateExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

uses(TestCase::class);

it('exports a blank presence calendar with merged day headings', function () {
    $dayHeaders = [];
    $shiftHeaders = [];
    $blankShifts = [];

    for ($day = 1; $day <= 31; $day++) {
        $dayHeaders = array_merge($dayHeaders, [$day, '']);
        $shiftHeaders = array_merge($shiftHeaders, ['in', 'out']);
        $blankShifts = array_merge($blankShifts, ['', '']);
    }

    $rows = [
        array_merge(['No', 'Division', 'Position', 'Name', 'User ID', 'Calendar 2026-12'], array_fill(0, 61, '')),
        array_merge(['', '', '', '', ''], $dayHeaders),
        array_merge(['', '', '', '', ''], $shiftHeaders),
        array_merge([1, 'Security', 'Head of Security', 'Mamat', 42], $blankShifts),
    ];
    $xlsx = Excel::raw(new PresenceTemplateExport($rows, 31), ExcelWriter::XLSX);
    $path = tempnam(sys_get_temp_dir(), 'presence-template-xlsx-');

    try {
        file_put_contents($path, $xlsx);
        $sheet = IOFactory::load($path)->getActiveSheet();

        expect($sheet->getCell('A1')->getValue())->toBe('No')
            ->and($sheet->getCell('B1')->getValue())->toBe('Division')
            ->and($sheet->getCell('C1')->getValue())->toBe('Position')
            ->and($sheet->getCell('D1')->getValue())->toBe('Name')
            ->and($sheet->getCell('E1')->getValue())->toBe('User ID')
            ->and($sheet->getCell('F1')->getValue())->toBe('Calendar 2026-12')
            ->and($sheet->getCell('F2')->getValue())->toBe(1)
            ->and($sheet->getCell('BN2')->getValue())->toBe(31)
            ->and($sheet->getCell('F3')->getValue())->toBe('in')
            ->and($sheet->getCell('G3')->getValue())->toBe('out')
            ->and($sheet->getCell('A4')->getValue())->toBe(1)
            ->and($sheet->getCell('B4')->getValue())->toBe('Security')
            ->and($sheet->getCell('C4')->getValue())->toBe('Head of Security')
            ->and($sheet->getCell('D4')->getValue())->toBe('Mamat')
            ->and($sheet->getCell('E4')->getValue())->toBe(42)
            ->and($sheet->getCell('BN4')->getValue())->toBeNull()
            ->and($sheet->getCell('BO4')->getValue())->toBeNull()
            ->and($sheet->getMergeCells())->toContain('F1:BO1')
            ->and($sheet->getMergeCells())->toContain('F2:G2')
            ->and($sheet->getMergeCells())->toContain('BN2:BO2');
    } finally {
        unlink($path);
    }
});
