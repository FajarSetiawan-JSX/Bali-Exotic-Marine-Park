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

class ProcessDownloadSchedulePDF implements ShouldQueue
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

        $author = User::findOrFail($this->userId);
        $month = Month::with('date.schedule.templete.user')->findOrFail($this->monthId);
        $dates = $month->date->sortBy('date')->values();
        $result = $dates->map(function ($date) {
            return [
                'date' => Carbon::parse($date->date)->format('d-m-Y'),
                'schedules' => $date->schedule->map(function ($schedule) {
                    $user = $schedule->templete->user;

                    return [
                        'work' => $schedule->templete->name,
                        'name' => $user->name,
                        'position' => $user->getposition() ?? '-',
                        'division' => $user->getdivision() ?? '-',
                    ];
                })->values(),
            ];
        });

        $tanggal = now()->format('d-m-Y');
        $by = $author->getlevel() == 1 ? 'Admin' : 'HRD';
        $periode = strtoupper(
            Carbon::parse($month->month . '-01')->locale('id')->translatedFormat('F Y')
        );
        $pdf = Pdf::loadView('Schedule', [
            'result' => $result,
            'tanggal' => $tanggal,
            'by' => $by,
            'periode' => $periode,
        ])->setPaper('a4', 'landscape');

        $path = 'download/schedule-' . $history->uuid . '.pdf';
        $stored = Storage::disk('public')->put($path, $pdf->output());

        if (!$stored) {
            throw new \RuntimeException('Failed to store the schedule PDF export.');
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

        Log::error('Schedule PDF export failed.', [
            'history_id' => $this->historyId,
            'exception' => $exception,
        ]);
    }
}
