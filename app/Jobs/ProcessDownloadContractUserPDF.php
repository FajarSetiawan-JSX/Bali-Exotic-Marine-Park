<?php

namespace App\Jobs;

use App\Models\ContractUser;
use App\Models\JobHistory;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class ProcessDownloadContractUserPDF implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private $user,
        private $author,
        private int $historyId
    ) {
        //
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
        $user = [
            'id' => $this->user->id,
            'name' => $this->user->name,
            'nik' => decrypt($this->user->nik),
            'division' => $this->user->getdivision(),
            'position' => $this->user->getposition(),
            'ttl' => $this->user->born_at ?? '-' . ', ' . $this->user->birthday ?? '-',
            'religion' => $this->user->religion ?? '-',
            'jk' => $this->user->gender ?? '-',
            'address' => $this->user->address ?? '-',
            'status' => $this->user->status_tk ?? '-',
            'phone' => decrypt($this->user->phone),
            'email' => $this->user->email ?? '-',
            'emergency' => decrypt($this->user->emergency),
            'bank' => $this->user->rekening ? decrypt($this->user->rekening) : '-',
            'bpjskes' => $this->user->bpjs_kes ? decrypt($this->user->bpjs_kes) : '-',
            'bpjsker' => $this->user->bpjs_tk ? decrypt($this->user->bpjs_tk) : '-',
            'in' => $this->user->created_at?->format('d-m-Y'),
        ];
        $contracts = ContractUser::where('user_id', '=', $user['id'])->orderBy('created_at', 'desc')->with(['contract'])->get();
        $result = $contracts->map(function ($contract) {
            $exp = Carbon::parse($contract->created_at)->addMonths($contract->contract->duration);
            return [
                'kontrak' => $contract->contract->name,
                'in' => $contract->created_at->format('d-m-Y'),
                'expired' => $exp->format('d-m-Y'),
                'duration' => $contract->contract->duration . ' bulan',
                'status' => now() < $exp ? 'Aktif' : 'Expired',
            ];
        });
        $tanggal = now()->format('d-m-Y');
        $by = $this->author->getlevel() == 1 ? 'Admin' : 'HRD';
        $divisi = $this->author->getlevel() == 1 ? 'Admin' : 'Office';
        $pdf = Pdf::loadView('UserPdf', ['user' => $user, 'tanggal' => $tanggal, 'by' => $by, 'divisi' => $divisi, 'contracts' => $result]);
        $path = 'download/user-' . $user['id'] . '-' . $history->uuid . '.pdf';
        Storage::disk('public')->put($path, $pdf->output());
        $history->update([
            'status' => 'ready',
            'completed_at' => now(),
            'path' => $path,
        ]);
    }
}
