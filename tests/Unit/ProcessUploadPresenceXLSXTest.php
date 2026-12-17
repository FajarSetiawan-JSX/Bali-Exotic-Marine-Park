<?php

use App\Jobs\ProcessUploadPresenceXLSX;
use App\Models\JobHistory;
use App\Models\Presences;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    Schema::create('job_histories', function (Blueprint $table) {
        $table->id();
        $table->string('uuid');
        $table->string('status');
        $table->timestamp('started_at')->nullable();
        $table->timestamp('completed_at')->nullable();
        $table->timestamps();
    });
    Schema::create('months', function (Blueprint $table) {
        $table->id();
        $table->string('month');
        $table->text('file')->nullable();
        $table->timestamps();
    });
    Schema::create('dates', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('month_id');
        $table->date('date');
        $table->timestamps();
    });
    Schema::create('templetes', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->timestamps();
    });
    Schema::create('schedules', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('date_id');
        $table->unsignedBigInteger('templete_id');
        $table->timestamps();
    });
    Schema::create('presences', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('schedule_id');
        $table->timestamp('in')->nullable();
        $table->timestamp('out')->nullable();
        $table->timestamps();
    });

    Storage::fake('public');
    $filePath = 'presence/upload.xlsx';
    DB::table('job_histories')->insert([
        'id' => 1,
        'uuid' => 'upload-test',
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('months')->insert([
        'id' => 1,
        'month' => '2026-12',
        'file' => $filePath,
    ]);
    DB::table('dates')->insert([
        ['id' => 1, 'month_id' => 1, 'date' => '2026-12-01'],
        ['id' => 2, 'month_id' => 1, 'date' => '2026-12-02'],
    ]);
    DB::table('templetes')->insert([
        ['id' => 1, 'user_id' => 11],
        ['id' => 2, 'user_id' => 32],
    ]);
    DB::table('schedules')->insert([
        ['id' => 100, 'date_id' => 1, 'templete_id' => 1],
        ['id' => 101, 'date_id' => 2, 'templete_id' => 1],
        ['id' => 102, 'date_id' => 2, 'templete_id' => 2],
    ]);
    DB::table('presences')->insert([
        'id' => 1,
        'schedule_id' => 100,
        'in' => '2026-12-01 07:00:00',
        'out' => '2026-12-01 16:00:00',
    ]);
});

afterEach(function () {
    foreach (['presences', 'schedules', 'templetes', 'dates', 'months', 'job_histories'] as $table) {
        Schema::dropIfExists($table);
    }
});

function createPresenceUploadFile(bool $invalidTime = false): void
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('F1', 'Calendar 2026-12');
    $sheet->setCellValue('F2', 1);
    $sheet->setCellValue('H2', 2);
    $sheet->setCellValue('F3', 'in');
    $sheet->setCellValue('G3', 'out');
    $sheet->setCellValue('H3', 'in');
    $sheet->setCellValue('I3', 'out');

    $sheet->setCellValue('E4', 32);
    $sheet->setCellValue('F4', '08:00');
    $sheet->setCellValue('G4', '17:00');
    $sheet->setCellValue('H4', '09:15');
    $sheet->setCellValue('I4', '18:00');

    $sheet->setCellValue('E5', 11);
    $sheet->setCellValue('F5', $invalidTime ? '25:99' : '08:30');
    $sheet->setCellValue('G5', '17:30');

    $temporaryPath = tempnam(sys_get_temp_dir(), 'presence-upload-');
    try {
        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($temporaryPath);
        Storage::disk('public')->put('presence/upload.xlsx', file_get_contents($temporaryPath));
    } finally {
        unlink($temporaryPath);
    }
}

it('creates or updates presences using the template user id and scheduled date', function () {
    createPresenceUploadFile();

    (new ProcessUploadPresenceXLSX(1, 1, 'presence/upload.xlsx'))->handle();

    $existing = Presences::where('schedule_id', 100)->firstOrFail();
    $emptyDay = Presences::where('schedule_id', 101)->firstOrFail();
    $secondUser = Presences::where('schedule_id', 102)->firstOrFail();

    expect($existing->in)->toBe('2026-12-01 08:30:00')
        ->and($existing->out)->toBe('2026-12-01 17:30:00')
        ->and($emptyDay->in)->toBeNull()
        ->and($emptyDay->out)->toBeNull()
        ->and($secondUser->in)->toBe('2026-12-02 09:15:00')
        ->and($secondUser->out)->toBe('2026-12-02 18:00:00')
        ->and(Presences::where('schedule_id', 100)->count())->toBe(1)
        ->and(DB::table('months')->where('id', 1)->value('file'))->toBeNull()
        ->and(Storage::disk('public')->exists('presence/upload.xlsx'))->toBeFalse()
        ->and(JobHistory::findOrFail(1)->status)->toBe('completed');
});

it('keeps the file and existing data when a time value is invalid', function () {
    createPresenceUploadFile(invalidTime: true);

    expect(fn () => (new ProcessUploadPresenceXLSX(1, 1, 'presence/upload.xlsx'))->handle())
        ->toThrow(ValidationException::class);

    expect(Presences::where('schedule_id', 100)->value('in'))->toBe('2026-12-01 07:00:00')
        ->and(Presences::where('schedule_id', 101)->exists())->toBeFalse()
        ->and(DB::table('months')->where('id', 1)->value('file'))->toBe('presence/upload.xlsx')
        ->and(Storage::disk('public')->exists('presence/upload.xlsx'))->toBeTrue();
});
