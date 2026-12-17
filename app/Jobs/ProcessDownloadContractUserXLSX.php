<?php

namespace App\Jobs;

use App\Exports\UserContractExport;
use App\Models\ContractUser;
use App\Models\JobHistory;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Throwable;

class ProcessDownloadContractUserXLSX implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private User $user,
        private User $author,
        private int $historyId
    ) {}

    public function handle(): void
    {
        $history = JobHistory::findOrFail($this->historyId);
        $history->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $authorRole = $this->author->getlevel() == 1 ? 'Admin' : 'HRD';
        $authorDivision = $this->author->getlevel() == 1 ? 'Admin' : 'Office';
        $rows = [
            ['DATA KARYAWAN'],
            ['ID', $this->user->id],
            ['Nama', $this->user->name],
            ['NIK', decrypt($this->user->nik)],
            ['Divisi', $this->user->getdivision() ?? '-'],
            ['Jabatan', $this->user->getposition() ?? '-'],
            ['Tempat, tanggal lahir', ($this->user->born_at ?? '-') . ', ' . ($this->user->birthday ?? '-')],
            ['Agama', $this->user->religion ?? '-'],
            ['Jenis kelamin', $this->user->gender ?? '-'],
            ['Alamat', $this->user->address ?? '-'],
            ['Status perkawinan', $this->user->status_tk ?? '-'],
            ['Telepon', $this->user->phone ? decrypt($this->user->phone) : '-'],
            ['Email', $this->user->email ?? '-'],
            ['Kontak darurat', $this->user->emergency ? decrypt($this->user->emergency) : '-'],
            ['Rekening', $this->user->rekening ? decrypt($this->user->rekening) : '-'],
            ['BPJS Kesehatan', $this->user->bpjs_kes ? decrypt($this->user->bpjs_kes) : '-'],
            ['BPJS Ketenagakerjaan', $this->user->bpjs_tk ? decrypt($this->user->bpjs_tk) : '-'],
            ['Tanggal bergabung', $this->user->created_at?->format('d-m-Y') ?? '-'],
            ['Tanggal cetak', now()->format('d-m-Y')],
            ['Dicetak oleh', $authorRole],
            ['Divisi pencetak', $authorDivision],
            [],
            ['RIWAYAT KONTRAK'],
            ['Nama kontrak', 'Tanggal mulai', 'Tanggal berakhir', 'Durasi', 'Status'],
        ];

        $contracts = ContractUser::query()
            ->where('user_id', $this->user->id)
            ->with('contract')
            ->orderByDesc('created_at')
            ->get();

        foreach ($contracts as $contractUser) {
            $contract = $contractUser->contract;
            $duration = $contract?->duration;
            $start = $contractUser->created_at;
            $expiration = ($start && $duration !== null)
                ? $start->copy()->addMonths((int) $duration)
                : null;

            $rows[] = [
                $contract?->name ?? '-',
                $start?->format('d-m-Y') ?? '-',
                $expiration?->format('d-m-Y') ?? '-',
                $duration !== null ? $duration . ' bulan' : '-',
                $expiration ? (now()->lt($expiration) ? 'Aktif' : 'Expired') : '-',
            ];
        }

        if ($contracts->isEmpty()) {
            $rows[] = ['Tidak ada riwayat kontrak.'];
        }

        $path = 'download/user-' . $this->user->id . '-' . $history->uuid . '.xlsx';
        $xlsx = Excel::raw(
            new UserContractExport($rows),
            ExcelWriter::XLSX
        );
        $stored = Storage::disk('public')->put($path, $xlsx);

        if (!$stored) {
            throw new \RuntimeException('Failed to store the user XLSX export.');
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

        Log::error('User XLSX export failed.', [
            'history_id' => $this->historyId,
            'exception' => $exception,
        ]);
    }
}
