<?php

namespace App\Jobs;

use App\Exports\AllUsersExport;
use App\Models\JobHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Throwable;

class ProcessDownloadAllUserXLSX implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private User $user,
        private int $historyId
    ) {}

    public function handle(): void
    {
        $history = JobHistory::findOrFail($this->historyId);
        $history->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $level = $this->user->getlevel();
        $tanggal = now()->format('d-m-Y');
        $rows = [
            ['DATA SELURUH KARYAWAN'],
            [
                'Tanggal cetak',
                $tanggal,
                'Dicetak oleh',
                $level == 1 ? 'Admin' : 'HRD',
                'Divisi',
                $level == 1 ? 'Admin' : 'Office',
            ],
            [
                'No.',
                'ID',
                'Nama',
                'NIK',
                'Divisi',
                'Jabatan',
                'Tempat, tanggal lahir',
                'Agama',
                'Jenis kelamin',
                'Status perkawinan',
                'Alamat',
                'Telepon',
                'Email',
                'Kontak darurat',
                'Rekening',
                'BPJS Kesehatan',
                'BPJS Ketenagakerjaan',
                'Tanggal bergabung',
                'Nama kontrak terkini',
                'Mulai kontrak',
                'Akhir kontrak',
                'Durasi kontrak',
                'Status kontrak',
            ],
        ];

        $users = User::whereHas('divisionPosition.divisionPosition.division.level', function ($query) {
            $query->where('level', '!=', 1);
        })->get();

        foreach ($users as $index => $user) {
            $contractUser = $user->contract()->with('contract')->latest()->first();
            $contractStart = $contractUser?->created_at;
            $duration = $contractUser?->contract?->duration;
            $contractExpiration = ($contractStart && $duration !== null)
                ? Carbon::parse($contractStart)->addMonths((int) $duration)
                : null;

            $rows[] = [
                $index + 1,
                $user->id,
                $user->name,
                $user->nik ? decrypt($user->nik) : '-',
                $user->getdivision() ?? '-',
                $user->getposition() ?? '-',
                ($user->born_at ?? '-') . ', ' . ($user->birthday ?? '-'),
                $user->religion ?? '-',
                $user->gender ?? '-',
                $user->status_tk ?? '-',
                $user->address ?? '-',
                $user->phone ? decrypt($user->phone) : '-',
                $user->email ?? '-',
                $user->emergency ? decrypt($user->emergency) : '-',
                $user->rekening ? decrypt($user->rekening) : '-',
                $user->bpjs_kes ? decrypt($user->bpjs_kes) : '-',
                $user->bpjs_tk ? decrypt($user->bpjs_tk) : '-',
                $user->created_at?->format('d-m-Y') ?? '-',
                $contractUser?->contract?->name ?? '-',
                $contractStart ? Carbon::parse($contractStart)->format('d-m-Y') : '-',
                $contractExpiration?->format('d-m-Y') ?? '-',
                $duration !== null ? $duration . ' bulan' : '-',
                $contractExpiration
                    ? (now()->lt($contractExpiration) ? 'Aktif' : 'Expired')
                    : '-',
            ];
        }

        if ($users->isEmpty()) {
            $rows[] = ['Tidak ada data karyawan.'];
        }

        $path = 'download/all-users-' . $history->uuid . '.xlsx';
        $xlsx = Excel::raw(
            new AllUsersExport($rows),
            ExcelWriter::XLSX
        );
        $stored = Storage::disk('public')->put($path, $xlsx);

        if (!$stored) {
            throw new \RuntimeException('Failed to store the all-users XLSX export.');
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

        Log::error('All-users XLSX export failed.', [
            'history_id' => $this->historyId,
            'exception' => $exception,
        ]);
    }
}
