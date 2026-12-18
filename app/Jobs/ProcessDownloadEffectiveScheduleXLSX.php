<?php

namespace App\Jobs;

use App\Exports\ScheduleExport;
use App\Models\JobHistory;
use App\Models\Month;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Throwable;

class ProcessDownloadEffectiveScheduleXLSX implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private User $user,
        private int $monthId,
        private int $historyId
    ) {}

    public function handle(): void
    {
        $history = JobHistory::findOrFail($this->historyId);
        $history->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $month = Month::with([
            'date.schedule.templete.user',
            'date.schedule.templete.templetetime.time',
            'date.schedule.reschedulefrom.approve.acknowledged',
            'date.schedule.reschedulefrom.to.templete.user',
            'date.schedule.reschedulefrom.to.templete.templetetime.time',
            'date.schedule.rescheduleto.approve.acknowledged',
            'date.schedule.rescheduleto.from.templete.user',
            'date.schedule.rescheduleto.from.templete.templetetime.time',
        ])->findOrFail($this->monthId);

        $dates = $month->date->sortBy('date')->values();
        $tanggal = now()->format('d-m-Y');
        $by = $this->user->getlevel() == 1 ? 'Admin' : 'HRD';
        $result = [];

        foreach ($dates as $date) {
            foreach ($date->schedule as $schedule) {
                $templete = $schedule->effectiveTemplete();
                $scheduledUser = $templete->user;
                $userId = $scheduledUser->id;

                if (!isset($result[$userId])) {
                    $result[$userId] = [
                        'divisi' => $scheduledUser->getdivision() ?? '-',
                        'jabatan' => $scheduledUser->getposition() ?? '-',
                        'nama' => $scheduledUser->name,
                        'jadwal' => [],
                    ];
                }

                $result[$userId]['jadwal'][$date->id] = $templete->name;
            }
        }

        $rows = [
            [
                'Dicetak oleh',
                'Pada',
                'Laporan ini merupakan jadwal yang telah disetujui dan berlaku untuk periode yang ditentukan.',
            ],
            [$by, $tanggal],
            ['', '', '', $month->month],
            array_merge(
                ['Divisi', 'Jabatan', 'Nama'],
                $dates->map(fn ($date) => (int) Carbon::parse($date->date)->format('j'))->all()
            ),
        ];

        foreach ($result as $employee) {
            $rows[] = array_merge(
                [$employee['divisi'], $employee['jabatan'], $employee['nama']],
                $dates->map(fn ($date) => $employee['jadwal'][$date->id] ?? '')->all()
            );
        }

        if ($result === []) {
            $rows[] = ['Tidak ada jadwal.'];
        }

        $path = 'download/effective-schedule-' . $history->uuid . '.xlsx';
        $xlsx = Excel::raw(
            new ScheduleExport($rows, $dates->count()),
            ExcelWriter::XLSX
        );
        $stored = Storage::disk('public')->put($path, $xlsx);

        if (!$stored) {
            throw new \RuntimeException('Failed to store the effective schedule XLSX export.');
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

        Log::error('Effective schedule XLSX export failed.', [
            'history_id' => $this->historyId,
            'exception' => $exception,
        ]);
    }
}
