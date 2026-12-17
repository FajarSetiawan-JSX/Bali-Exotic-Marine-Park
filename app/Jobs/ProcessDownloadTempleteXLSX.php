<?php

namespace App\Jobs;

use App\Exports\PresenceTemplateExport;
use App\Models\JobHistory;
use App\Models\Month;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Throwable;

class ProcessDownloadTempleteXLSX implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $historyId,
        public int $monthId,
        public int $userId
    ) {}

    public function handle(): void
    {
        $history = JobHistory::findOrFail($this->historyId);
        $history->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $month = Month::with([
            'date.schedule.templete.user.divisionPosition.divisionPosition.position',
            'date.schedule.templete.divisionworktime.division',
        ])->findOrFail($this->monthId);
        $dates = $month->date->sortBy('date')->values();
        $employees = [];

        foreach ($dates as $date) {
            foreach ($date->schedule as $schedule) {
                $templete = $schedule->templete;
                $user = $templete->user;

                if (isset($employees[$user->id])) {
                    continue;
                }

                $employees[$user->id] = [
                    'division' => $user->getdivision() ?? $templete->divisionworktime->division->name,
                    'position' => $user->getposition() ?? '-',
                    'position_order' => $user->getrole() ?? '-',
                    'name' => $user->name,
                    'user_id' => $user->id,
                ];
            }
        }

        $employees = array_values($employees);
        usort($employees, static function (array $first, array $second): int {
            return strnatcasecmp($first['division'], $second['division'])
                ?: strnatcasecmp($first['position_order'], $second['position_order'])
                ?: strnatcasecmp($first['name'], $second['name']);
        });

        $header = ['No', 'Division', 'Position', 'Name', 'User ID', 'Calendar ' . $month->month];
        if ($dates->isNotEmpty()) {
            $header = array_merge($header, array_fill(0, $dates->count() * 2 - 1, ''));
        }
        $rows = [
            $header,
            array_merge(
                ['', '', '', '', ''],
                $dates->map(fn ($date) => (int) \Carbon\Carbon::parse($date->date)->format('j'))
                    ->flatMap(fn ($day) => [$day, ''])
                    ->all()
            ),
            array_merge(['', '', '', '', ''], $dates->flatMap(fn () => ['in', 'out'])->all()),
        ];

        foreach ($employees as $index => $employee) {
            $rows[] = array_merge(
                [$index + 1, $employee['division'], $employee['position'], $employee['name'], $employee['user_id']],
                array_fill(0, $dates->count() * 2, '')
            );
        }

        $path = 'download/templete-' . $history->uuid . '.xlsx';
        $xlsx = Excel::raw(
            new PresenceTemplateExport($rows, $dates->count()),
            ExcelWriter::XLSX
        );
        $stored = Storage::disk('public')->put($path, $xlsx);

        if (!$stored) {
            throw new \RuntimeException('Failed to store the presence template XLSX export.');
        }

        $history->update([
            'status' => 'ready',
            'completed_at' => now(),
            'path' => $path,
        ]);
    }

    public function failed(Throwable $exception): void
    {
        JobHistory::whereKey($this->historyId)->update([
            'status' => 'failed',
            'completed_at' => now(),
        ]);

        Log::error('Presence template XLSX export failed.', [
            'history_id' => $this->historyId,
            'exception' => $exception,
        ]);
    }
}
