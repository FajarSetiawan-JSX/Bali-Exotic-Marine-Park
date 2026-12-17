<?php

namespace App\Jobs;

use App\Models\JobHistory;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class ProcessDownloadAllUserPDF implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private $user,
        private int $historyId
    ) {}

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
        $users = User::whereHas('divisionPosition.divisionPosition.division.level', function ($query) {
            $query->where('level', '!=', 1);
        })->get()->map(function ($user) {
            $contractUser = $user->contract()->with('contract')->latest()->first();
            $contractStart = $contractUser?->created_at;
            $duration = $contractUser?->contract?->duration;
            $contractExpiration = ($contractStart && $duration)
                ? Carbon::parse($contractStart)->addMonths($duration)
                : null;

            return [
                'id' => $user->id,
                'name' => $user->name,
                'nik' => decrypt($user->nik),
                'division' => $user->getdivision(),
                'position' => $user->getposition(),
                'ttl' => ($user->born_at ?? '-') . ', ' . ($user->birthday ?? '-'),
                'religion' => $user->religion ?? '-',
                'jk' => $user->gender ?? '-',
                'address' => $user->address ?? '-',
                'status' => $user->status_tk ?? '-',
                'phone' => decrypt($user->phone),
                'email' => $user->email ?? '-',
                'emergency' => decrypt($user->emergency),
                'bank' => $user->rekening ? decrypt($user->rekening) : '-',
                'bpjskes' => $user->bpjs_kes ? decrypt($user->bpjs_kes) : '-',
                'bpjsker' => $user->bpjs_tk ? decrypt($user->bpjs_tk) : '-',
                'in' => $user->created_at?->format('d-m-Y'),
                'contract_name' => $contractUser?->contract?->name ?? '-',
                'contract_in' => $contractStart ? Carbon::parse($contractStart)->format('d-m-Y') : '-',
                'contract_exp' => $contractExpiration?->format('d-m-Y') ?? '-',
                'contract_duration' => $duration ? $duration . ' bulan' : '-',
                'contract_status' => $contractExpiration && now()->lt($contractExpiration) ? 'AKTIF' : 'EXPIRED',
            ];
        });

        $tanggal = now()->format('d-m-Y');
        $by = $this->user->getlevel() == 1 ? 'Admin' : 'HRD';
        $divisi = $this->user->getlevel() == 1 ? 'Admin' : 'Office';
        $pdf = Pdf::loadView('AllUserPdf', [
            'users' => $users,
            'tanggal' => $tanggal,
            'by' => $by,
            'divisi' => $divisi,
            'total' => $users->count(),
        ]);
        $path = 'download/all-users-' . $history->uuid . '.pdf';
        Storage::disk('public')->put($path, $pdf->output());
        $history->update([
            'status' => 'ready',
            'completed_at' => now(),
            'path' => $path,
        ]);
    }
}
