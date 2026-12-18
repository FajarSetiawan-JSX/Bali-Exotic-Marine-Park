<?php

namespace App\Jobs;

use App\Models\JobHistory;
use App\Models\Month;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessDownloadEffectiveSchedulePDF implements ShouldQueue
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
        $result = $dates->map(function ($date) {
            return [
                'date' => Carbon::parse($date->date)->format('d-m-Y'),
                'schedules' => $date->schedule->map(function ($schedule) {
                    $templete = $schedule->effectiveTemplete();
                    $user = $templete->user;

                    return [
                        'work' => $templete->name,
                        'name' => $user->name,
                        'position' => $user->getposition() ?? '-',
                        'division' => $user->getdivision() ?? '-',
                    ];
                })->values(),
            ];
        });

        $tanggal = now()->format('d-m-Y');
        $by = $this->user->getlevel() == 1 ? 'Admin' : 'HRD';
        $periode = strtoupper(
            Carbon::parse($month->month . '-01')->locale('id')->translatedFormat('F Y')
        );
        $pdf = Pdf::loadView('EffectiveSchedule', [
            'result' => $result,
            'tanggal' => $tanggal,
            'by' => $by,
            'periode' => $periode,
        ])->setPaper('a4', 'landscape');

        $path = 'download/effective-schedule-' . $history->uuid . '.pdf';
        $stored = Storage::disk('public')->put($path, $pdf->output());

        if (!$stored) {
            throw new \RuntimeException('Failed to store the effective schedule PDF export.');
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

        Log::error('Effective schedule PDF export failed.', [
            'history_id' => $this->historyId,
            'exception' => $exception,
        ]);
    }
}
