<?php

use App\Jobs\ProcessDownloadTempleteXLSX;
use App\Models\JobHistory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    Schema::create('job_histories', function (Blueprint $table) {
        $table->id();
        $table->string('uuid');
        $table->string('status');
        $table->timestamp('started_at')->nullable();
        $table->timestamp('completed_at')->nullable();
        $table->text('path')->nullable();
        $table->timestamps();
    });
    Schema::create('months', function (Blueprint $table) {
        $table->id();
        $table->string('month');
    });
    Schema::create('dates', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('month_id');
        $table->date('date');
    });
    Schema::create('schedules', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('date_id');
        $table->unsignedBigInteger('templete_id');
    });
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
    });
    Schema::create('divisions', function (Blueprint $table) {
        $table->id();
        $table->string('name');
    });
    Schema::create('positions', function (Blueprint $table) {
        $table->id();
        $table->string('name');
    });
    Schema::create('division_positions', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->unsignedBigInteger('position_id');
        $table->unsignedBigInteger('division_id');
    });
    Schema::create('user_division_positions', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('division_position_id');
    });
    Schema::create('division_work_times', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('division_id');
    });
    Schema::create('templetes', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('division_work_time_id');
        $table->boolean('active');
    });
});

afterEach(function () {
    foreach ([
        'templetes',
        'schedules',
        'division_work_times',
        'user_division_positions',
        'division_positions',
        'positions',
        'divisions',
        'users',
        'dates',
        'months',
        'job_histories',
    ] as $table) {
        Schema::dropIfExists($table);
    }
});

it('exports only users scheduled in the selected month, once per user', function () {
    Storage::fake('public');

    DB::table('job_histories')->insert([
        'id' => 1,
        'uuid' => 'template-test',
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('months')->insert([
        ['id' => 1, 'month' => '2026-12'],
        ['id' => 2, 'month' => '2027-01'],
    ]);
    DB::table('dates')->insert([
        ['id' => 1, 'month_id' => 1, 'date' => '2026-12-01'],
        ['id' => 2, 'month_id' => 1, 'date' => '2026-12-02'],
        ['id' => 3, 'month_id' => 2, 'date' => '2027-01-01'],
    ]);
    DB::table('divisions')->insert([
        ['id' => 1, 'name' => 'Security'],
        ['id' => 2, 'name' => 'Aquarium'],
    ]);
    DB::table('positions')->insert([
        ['id' => 1, 'name' => 'Head'],
        ['id' => 2, 'name' => 'Staff'],
    ]);
    DB::table('division_positions')->insert([
        ['id' => 1, 'name' => 'Head of Security', 'position_id' => 1, 'division_id' => 1],
        ['id' => 2, 'name' => 'Staff Security', 'position_id' => 2, 'division_id' => 1],
        ['id' => 3, 'name' => 'Head of Aquarium', 'position_id' => 1, 'division_id' => 2],
    ]);
    DB::table('users')->insert([
        ['id' => 1, 'name' => 'Mamat'],
        ['id' => 2, 'name' => 'Budi'],
        ['id' => 3, 'name' => 'Ani'],
        ['id' => 4, 'name' => 'Lina'],
    ]);
    DB::table('user_division_positions')->insert([
        ['user_id' => 1, 'division_position_id' => 1],
        ['user_id' => 2, 'division_position_id' => 2],
        ['user_id' => 3, 'division_position_id' => 3],
        ['user_id' => 4, 'division_position_id' => 2],
    ]);
    DB::table('division_work_times')->insert([
        ['id' => 1, 'division_id' => 1],
        ['id' => 2, 'division_id' => 1],
        ['id' => 3, 'division_id' => 2],
        ['id' => 4, 'division_id' => 1],
    ]);
    DB::table('templetes')->insert([
        ['id' => 1, 'user_id' => 1, 'division_work_time_id' => 1, 'active' => true],
        ['id' => 2, 'user_id' => 2, 'division_work_time_id' => 2, 'active' => true],
        ['id' => 3, 'user_id' => 3, 'division_work_time_id' => 3, 'active' => true],
        ['id' => 4, 'user_id' => 4, 'division_work_time_id' => 4, 'active' => false],
    ]);
    DB::table('schedules')->insert([
        ['id' => 1, 'date_id' => 1, 'templete_id' => 1],
        ['id' => 2, 'date_id' => 2, 'templete_id' => 1],
        ['id' => 3, 'date_id' => 3, 'templete_id' => 3],
        ['id' => 4, 'date_id' => 1, 'templete_id' => 4],
    ]);

    (new ProcessDownloadTempleteXLSX(1, 1, 1))->handle();

    $history = JobHistory::findOrFail(1);
    $path = tempnam(sys_get_temp_dir(), 'presence-template-job-');

    try {
        file_put_contents($path, Storage::disk('public')->get($history->path));
        $sheet = IOFactory::load($path)->getActiveSheet();

        expect($history->status)->toBe('ready')
            ->and($sheet->getCell('A4')->getValue())->toBe(1)
            ->and($sheet->getCell('B4')->getValue())->toBe('Security')
            ->and($sheet->getCell('C4')->getValue())->toBe('Head of Security')
            ->and($sheet->getCell('D4')->getValue())->toBe('Mamat')
            ->and($sheet->getCell('E4')->getValue())->toBe(1)
            ->and($sheet->getCell('B5')->getValue())->toBe('Security')
            ->and($sheet->getCell('C5')->getValue())->toBe('Staff Security')
            ->and($sheet->getCell('D5')->getValue())->toBe('Lina')
            ->and($sheet->getCell('E5')->getValue())->toBe(4)
            ->and($sheet->getCell('D6')->getValue())->toBeNull();
    } finally {
        unlink($path);
    }
});
