<?php

use App\Exports\AllUsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

uses(TestCase::class);

it('preserves long NIK values as text in the all-users XLSX', function () {
    $nik = '002000123456789012';
    $xlsx = Excel::raw(new AllUsersExport([
        ['DATA SELURUH KARYAWAN'],
        ['Tanggal cetak', '08-12-2026', 'Dicetak oleh', 'Admin', 'Divisi', 'Admin'],
        ['No.', 'ID', 'Nama', 'NIK'],
        [1, 2, 'Test User', $nik],
    ]), ExcelWriter::XLSX);
    $path = tempnam(sys_get_temp_dir(), 'all-users-xlsx-');

    try {
        file_put_contents($path, $xlsx);
        $sheet = IOFactory::load($path)->getActiveSheet();

        expect($sheet->getCell('D4')->getValue())->toBe($nik)
            ->and($sheet->getCell('D4')->getDataType())->toBe(DataType::TYPE_STRING);
    } finally {
        unlink($path);
    }
});
