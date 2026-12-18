<?php

namespace App\Jobs;

use App\Models\Absen;
use App\Models\JobHistory;
use App\Models\Month;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class ProcessDownloadAbsencePDF implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private $user,
        private $month,
        private int $historyId
    )
    {
        
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        
        $history = JobHistory::find($this->historyId);
        $history->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $month = Month::findOrFail($this->month);
        $period = \Carbon\Carbon::parse($month->month . '-01')->locale('id')->translatedFormat('F Y');

        $absences = Absen::whereHas('schedule.date.month', function ($query) {
            $query->where('id', '=', $this->month);
        })->with(['schedule.date.month', 'schedule.templete.user', 'reason', 'approve.acknowledged'])->get()->map(function ($absence) {
            return [
                'id' => $absence->id,
                'at' => $absence->created_at,
                'name' => $absence->schedule?->templete?->user?->name,
                'division' => $absence->schedule?->templete?->user?->getdivision() ?? '-',
                'position' => $absence->schedule?->templete?->user?->getposition() ?? '-',
                'date' => $absence->schedule?->date?->date,
                'reason' => $absence->reason?->name,
                'additional' => $absence->information,
                'approve' => $absence->approve?->approve ? 'Approved' : 'Waiting Approval',
                'acknowledged' => $absence->approve?->acknowledged?->acknowledged ? 'Acknowledged' : 'Waiting Acknowledgement',
            ];
        });
        $tanggal = now()->format('d-m-Y');
        $name = $this->user->name;
        $position = $this->user->getposition();
        $pdf = Pdf::loadView('AbsencePdf', [
            'name' => $name,
            'position' => $position,
            'period' => $period,
            'tanggal' => $tanggal,
            'absences' => $absences,
        ]);
        $path = 'download/absence-' . $this->user->id . '-' . $history->uuid . '.pdf';
        Storage::disk('public')->put($path, $pdf->output());
        $history->update([
            'status' => 'ready',
            'completed_at' => now(),
            'path' => $path,
        ]);
    }
}
