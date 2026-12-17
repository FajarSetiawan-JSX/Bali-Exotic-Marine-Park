<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetPresencesResource;
use App\Jobs\ProcessDownloadTempleteXLSX;
use App\Jobs\ProcessUploadPresenceXLSX;
use App\Models\JobHistory;
use App\Models\Month;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class PresenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $valid = $request->validate([
            'month' => 'nullable|integer|exists:months,id',
            'search' => 'nullable|string|max:255',
        ]);
        $relations = [
            'date.schedule.templete.user.divisionPosition.divisionPosition.division',
            'date.schedule.templete.user.divisionPosition.divisionPosition.position',
            'date.schedule.templete.divisionworktime.division',
            'date.schedule.presence',
        ];
        $month = isset($valid['month'])
            ? Month::with($relations)->findOrFail($valid['month'])
            : Month::with($relations)->where('month', now()->format('Y-m'))->first();

        $monthValue = $month?->month ?? now()->format('Y-m');
        $dates = $month
            ? $month->date->sortBy('date')->values()
            : collect(range(1, Carbon::now()->daysInMonth))->map(
                fn (int $day) => Carbon::now()->startOfMonth()->addDays($day - 1)
            );
        $days = $dates->map(function ($date) use ($month): array {
            $date = Carbon::parse($month ? $date->date : $date);
            return [
                'date' => $date->toDateString(),
                'number' => (int) $date->format('j'),
                'weekday' => $date->format('D'),
            ];
        })->values();

        $employees = [];
        $search = Str::lower(trim($valid['search'] ?? ''));
        $scheduleDates = $month ? $month->date->sortBy('date') : collect();

        foreach ($scheduleDates as $date) {
            $day = (int) Carbon::parse($date->date)->format('j');

            foreach ($date->schedule as $schedule) {
                $templete = $schedule->templete;
                $user = $templete?->user;
                if (!$user) {
                    continue;
                }

                if (!isset($employees[$user->id])) {
                    $divisionPosition = $user->divisionPosition?->divisionPosition;
                    $division = $divisionPosition?->division?->name
                        ?? $templete->divisionworktime?->division?->name
                        ?? '-';

                    $employees[$user->id] = [
                        'id' => $user->id,
                        'name' => $user->name,
                        'profile' => $user->profile,
                        'division' => $division,
                        'position' => $divisionPosition?->name ?? '-',
                        'presences' => [],
                    ];
                }

                $presence = $schedule->presence;
                $employees[$user->id]['presences'][$day] = [
                    'in' => $presence?->in ? Carbon::parse($presence->in)->format('H:i') : null,
                    'out' => $presence?->out ? Carbon::parse($presence->out)->format('H:i') : null,
                ];
            }
        }

        $employees = array_values(array_filter($employees, static function (array $employee) use ($search): bool {
            $searchable = Str::lower(implode(' ', [
                $employee['name'],
                $employee['division'],
                $employee['position'],
            ]));

            return $search === '' || Str::contains($searchable, $search);
        }));
        usort($employees, static fn (array $first, array $second): int =>
            strnatcasecmp($first['division'], $second['division'])
            ?: strnatcasecmp($first['position'], $second['position'])
            ?: strnatcasecmp($first['name'], $second['name'])
        );

        return GetPresencesResource::collection($employees)->additional([
            'month' => $monthValue,
            'days' => $days,
            'uploading' => (bool) $month?->file,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function upload(Request $request)
    {
        $valid = $request->validate([
            'month' => 'required|exists:months,id',
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);
        $month = Month::findOrFail($valid['month']);
        $user = Auth::user();
        DB::beginTransaction();
        $path = null;
        try {
            $path = $request->file('file')->store('presence', 'public');
            if (!$path) {
                throw new RuntimeException('Failed to store the presence XLSX file.');
            }

            $month->update([
                'file' => $path,
            ]);
            $history = JobHistory::create([
                'user_id' => $user->id,
                'job_id' => null,
                'uuid' => Str::uuid(),
                'name' => 'Process Upload Presence XLSX',
                'queue' => 'upload_presence_xlsx',
                'status' => 'pending',
                'action' => 'upload',
                'type' => 'xlsx',
                'started_at' => null,
                'completed_at' => null,
                'path' => null,
            ]);
            $jobId = Queue::connection('database')->pushOn(
                'upload_presence_xlsx',
                new ProcessUploadPresenceXLSX($history->id, $month->id, $path)
            );
            $history->update([
                'job_id' => $jobId,
            ]);
            $user->log()->create([
                'log' => 'Request upload presence XLSX at ' . now(),
            ]);
            DB::commit();
            return response()->json([
                'message' => 'Request upload presence XLSX has been created!',
                'id' => $history->id,
            ], 202);
        } catch (Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            Log::error([
                'title' => 'Upload Presence',
                'file' => 'Controller : api/Specific/PresenceController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function templete(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'month' => 'required|exists:months,id',
        ],[
            'required' => 'The :attribute field is required.',
            'exists' => 'The selected :attribute is invalid.',
        ])->validate();
        $user = Auth::user();
        DB::beginTransaction();
        try {
            $history = JobHistory::create([
                'user_id' => $user->id,
                'job_id' => null,
                'uuid' => Str::uuid(),
                'name' => 'Process Download Templete XLSX',
                'queue' => 'download_templete_xlsx',
                'status' => 'pending',
                'action' => 'download',
                'type' => 'xlsx',
                'started_at' => null,
                'completed_at' => null,
                'path' => null,
            ]);
            $jobId = Queue::connection('database')->pushOn(
                'download_templete_xlsx',
                new ProcessDownloadTempleteXLSX($history->id, $valid['month'], $user->id)
            );
            $history->update([
                'job_id' => $jobId,
            ]);
            $user->log()->create([
                'log' => 'Request download XLSX templete presence for month ID ' . $valid['month'] . ' with job history ID ' . $history->id,
            ]);
            DB::commit();
            return response()->json(['message' => 'Request download XLSX templete presence has been created!', 'id' => $history->id]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Download XLSX templete presence',
                'file' => 'Controller : api/Specific/ScheduleController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
