<?php

namespace App\Jobs;

use App\Exports\AbsenceExport;
use App\Models\Absen;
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

class ProcessDownloadAbsenceXLSX implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private User $user,
        private int $month,
        private int $historyId
    ) {}

    public function handle(): void
    {
        $history = JobHistory::findOrFail($this->historyId);
        $history->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $month = Month::findOrFail($this->month);
        $period = Carbon::parse($month->month . '-01')
            ->locale('id')
            ->translatedFormat('F Y');
        $tanggal = now()->format('d-m-Y');

        $absences = Absen::whereHas('schedule.date.month', function ($query) {
            $query->where('id', '=', $this->month);
        })->with([
            'schedule.date',
            'schedule.templete.user',
            'reason',
            'approve.acknowledged',
        ])->get();

        $rows = [
            ['Periode', 'Nama Petugas', 'Jabatan', 'Tanggal cetak'],
            [
                $period,
                $this->user->name,
                $this->user->getposition() ?? '-',
                $tanggal,
            ],
            [
                'No',
                'Division',
                'Position',
                'Name',
                'Date',
                'Reason',
                'Additional',
                'Status Approval',
                'Status Acknowledged',
            ],
        ];

        foreach ($absences as $index => $absence) {
            $absenceDate = $absence->schedule?->date?->date;

            $rows[] = [
                $index + 1,
                $absence->schedule?->templete?->user?->getdivision() ?? '-',
                $absence->schedule?->templete?->user?->getposition() ?? '-',
                $absence->schedule?->templete?->user?->name ?? 'Unknown employee',
                $absenceDate ? Carbon::parse($absenceDate)->format('d-m-Y') : '-',
                $absence->reason?->name ?? '-',
                $absence->information ?? '-',
                $absence->approve?->approve ? 'Approved' : 'Waiting Approval',
                $absence->approve?->acknowledged?->acknowledged
                    ? 'Acknowledged'
                    : 'Waiting Acknowledgement',
            ];
        }

        if ($absences->isEmpty()) {
            $rows[] = ['Tidak ada data absensi pada periode ini.'];
        }

        $path = 'download/absence-' . $this->user->id . '-' . $history->uuid . '.xlsx';
        $xlsx = Excel::raw(new AbsenceExport($rows), ExcelWriter::XLSX);
        $stored = Storage::disk('public')->put($path, $xlsx);

        if (!$stored) {
            throw new \RuntimeException('Failed to store the absence XLSX export.');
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

        Log::error('Absence XLSX export failed.', [
            'history_id' => $this->historyId,
            'exception' => $exception,
        ]);
    }
}
