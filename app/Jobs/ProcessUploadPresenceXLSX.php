<?php

namespace App\Jobs;

use App\Models\JobHistory;
use App\Models\Month;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class ProcessUploadPresenceXLSX implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $historyId,
        public int $monthId,
        public string $filePath
    ) {}

    public function handle(): void
    {
        $history = JobHistory::findOrFail($this->historyId);
        $history->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $month = Month::with('date.schedule.templete')->findOrFail($this->monthId);
        $disk = Storage::disk('public');
        if (!$disk->exists($this->filePath)) {
            throw new \RuntimeException('The uploaded presence XLSX file could not be found.');
        }

        $spreadsheet = IOFactory::load($disk->path($this->filePath));
        $sheet = $spreadsheet->getActiveSheet();
        if (trim((string) $sheet->getCell('F1')->getValue()) !== 'Calendar ' . $month->month) {
            throw ValidationException::withMessages([
                'file' => 'The uploaded template does not match the selected month.',
            ]);
        }

        $datesByDay = [];
        $schedulesByDayAndUser = [];

        foreach ($month->date as $date) {
            $dateValue = (string) $date->date;
            $day = (int) date('j', strtotime($dateValue));
            $datesByDay[$day] = $dateValue;

            foreach ($date->schedule as $schedule) {
                $userId = (int) $schedule->templete->user_id;
                $schedulesByDayAndUser[$day][$userId][] = $schedule;
            }
        }

        $dateColumns = [];
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

        for ($column = 6; $column <= $highestColumnIndex; $column += 2) {
            $dayValue = $sheet->getCell([$column, 2])->getValue();
            if ($dayValue === null || trim((string) $dayValue) === '') {
                continue;
            }

            if (
                !is_numeric($dayValue)
                || (float) $dayValue !== (float) (int) $dayValue
                || (int) $dayValue < 1
                || (int) $dayValue > 31
                || !isset($datesByDay[(int) $dayValue])
            ) {
                throw ValidationException::withMessages([
                    'file' => "Invalid date heading in column {$column}.",
                ]);
            }

            $inHeader = strtolower(trim((string) $sheet->getCell([$column, 3])->getValue()));
            $outHeader = strtolower(trim((string) $sheet->getCell([$column + 1, 3])->getValue()));
            if ($inHeader !== 'in' || $outHeader !== 'out') {
                throw ValidationException::withMessages([
                    'file' => "Invalid in/out headings for day {$dayValue}.",
                ]);
            }

            $dateColumns[] = [
                'day' => (int) $dayValue,
                'in_column' => $column,
                'out_column' => $column + 1,
            ];
        }

        if ($dateColumns === []) {
            throw ValidationException::withMessages([
                'file' => 'No date columns were found in the uploaded template.',
            ]);
        }

        $updates = [];
        $userRows = 0;
        $highestRow = $sheet->getHighestRow();

        for ($row = 4; $row <= $highestRow; $row++) {
            $userIdValue = $sheet->getCell([5, $row])->getValue();
            if ($userIdValue === null || trim((string) $userIdValue) === '') {
                continue;
            }

            if (!is_numeric($userIdValue) || (int) $userIdValue < 1 || (float) $userIdValue !== (float) (int) $userIdValue) {
                throw ValidationException::withMessages([
                    'file' => "Invalid User ID on row {$row}.",
                ]);
            }

            $userRows++;
            $userId = (int) $userIdValue;

            foreach ($dateColumns as $dateColumn) {
                $matchingSchedules = $schedulesByDayAndUser[$dateColumn['day']][$userId] ?? [];
                if ($matchingSchedules === []) {
                    continue;
                }

                if (count($matchingSchedules) > 1) {
                    throw ValidationException::withMessages([
                        'file' => "More than one schedule matches User ID {$userId} on day {$dateColumn['day']}.",
                    ]);
                }

                $schedule = $matchingSchedules[0];
                $date = $datesByDay[$dateColumn['day']];
                $updates[] = [
                    'schedule' => $schedule,
                    'in' => $this->presenceDateTime(
                        $sheet->getCell([$dateColumn['in_column'], $row])->getValue(),
                        $date,
                        $row,
                        'in'
                    ),
                    'out' => $this->presenceDateTime(
                        $sheet->getCell([$dateColumn['out_column'], $row])->getValue(),
                        $date,
                        $row,
                        'out'
                    ),
                ];
            }
        }

        if ($userRows === 0) {
            throw ValidationException::withMessages([
                'file' => 'No users were found in the uploaded template.',
            ]);
        }

        DB::transaction(function () use ($updates): void {
            foreach ($updates as $update) {
                $update['schedule']->presence()->updateOrCreate([], [
                    'in' => $update['in'],
                    'out' => $update['out'],
                ]);
            }
        });

        if (!$disk->delete($this->filePath)) {
            throw new \RuntimeException('Failed to delete the processed presence XLSX file.');
        }

        Month::whereKey($this->monthId)
            ->where('file', $this->filePath)
            ->update(['file' => null]);

        $history->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    private function presenceDateTime(mixed $value, string $date, int $row, string $field): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        if (is_numeric($value)) {
            $timeFraction = (float) $value;
            if ($timeFraction < 0 || $timeFraction >= 1) {
                throw ValidationException::withMessages([
                    'file' => "Invalid {$field} time on row {$row}.",
                ]);
            }

            $seconds = (int) round($timeFraction * 86400) % 86400;
            $time = gmdate('H:i:s', $seconds);
        } else {
            $parts = [];
            if (!preg_match('/^([01]?\d|2[0-3]):([0-5]\d)(?::([0-5]\d))?$/', trim((string) $value), $parts)) {
                throw ValidationException::withMessages([
                    'file' => "Invalid {$field} time on row {$row}. Use HH:MM or HH:MM:SS.",
                ]);
            }

            $time = sprintf('%02d:%02d:%02d', $parts[1], $parts[2], $parts[3] ?? 0);
        }

        return $date . ' ' . $time;
    }

    public function failed(Throwable $exception): void
    {
        JobHistory::whereKey($this->historyId)->update([
            'status' => 'failed',
            'completed_at' => now(),
        ]);

        Log::error('Presence XLSX upload failed.', [
            'history_id' => $this->historyId,
            'month_id' => $this->monthId,
            'exception' => $exception,
        ]);
    }
}
