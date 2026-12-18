<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\General\GetEffectiveScheduleResource;
use App\Jobs\ProcessDownloadEffectiveSchedulePDF;
use App\Jobs\ProcessDownloadEffectiveScheduleXLSX;
use App\Models\JobHistory;
use App\Models\Month;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EffectiveScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $month = Month::with([
            'date.schedule.templete.user',
            'date.schedule.templete.user.divisionPosition.divisionPosition.division',
            'date.schedule.templete.templetetime.time',
            'date.schedule.reschedulefrom.approve.acknowledged',
            'date.schedule.reschedulefrom.to.templete.user',
            'date.schedule.reschedulefrom.to.templete.templetetime.time',
            'date.schedule.rescheduleto.approve.acknowledged',
            'date.schedule.rescheduleto.from.templete.user',
            'date.schedule.rescheduleto.from.templete.templetetime.time',
            'date.schedule.absen.reason',
            'date.schedule.absen.approve.acknowledged',
        ]);
        if ($request->filled('month')) {
            $month = $month->where('month', '=', $request->month)->first();
        } else {
            $month = $month->where('month', '=', now()->format('Y-m'))->first();
        }
        return new GetEffectiveScheduleResource($month);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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

    public function pdf(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'month' => 'required|exists:months,id',
        ], [
            'required' => ':attribute is required.',
            'exists' => ':attribute does not exist.',
        ])->validate();
        $user = Auth::user();
        DB::beginTransaction();
        try {
            //ProcessDownloadContractUserPDF::dispatch($user, $author)->onQueue('download_user_pdf');
            $history = JobHistory::create([
                'user_id' => $user->id,
                'job_id' => null,
                'uuid' => Str::uuid(),
                'name' => 'Process Download Effective Schedule PDF',
                'queue' => 'download_effective_schedule_pdf',
                'status' => 'pending',
                'action' => 'download',
                'type' => 'pdf',
                'started_at' => null,
                'completed_at' => null,
                'path' => null,
            ]);
            $jobId = Queue::connection('database')->pushOn(
                'download_effective_schedule_pdf',
                new ProcessDownloadEffectiveSchedulePDF($user, $valid['month'], $history->id)
            );
            $history->update([
                'job_id' => $jobId,
            ]);
            $user->log()->create([
                'log' => 'Request download PDF effective schedule.',
            ]);
            DB::commit();
            return response()->json(['message' => 'Request download PDF effective schedule has been created!', 'id' => $history->id]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create request download PDF effective schedule',
                'file' => 'Controller : api/Specific/EffectiveScheduleController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function xlsx(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'month' => 'required|exists:months,id',
        ], [
            'required' => ':attribute is required.',
            'exists' => ':attribute does not exist.',
        ])->validate();
        $user = Auth::user();
        DB::beginTransaction();
        try {
            //ProcessDownloadContractUserPDF::dispatch($user, $author)->onQueue('download_user_pdf');
            $history = JobHistory::create([
                'user_id' => $user->id,
                'job_id' => null,
                'uuid' => Str::uuid(),
                'name' => 'Process Download Effective Schedule XLSX',
                'queue' => 'download_effective_schedule_xlsx',
                'status' => 'pending',
                'action' => 'download',
                'type' => 'xlsx',
                'started_at' => null,
                'completed_at' => null,
                'path' => null,
            ]);
            $jobId = Queue::connection('database')->pushOn(
                'download_effective_schedule_xlsx',
                new ProcessDownloadEffectiveScheduleXLSX($user, $valid['month'], $history->id)
            );
            $history->update([
                'job_id' => $jobId,
            ]);
            $user->log()->create([
                'log' => 'Request download XLSX effective schedule.',
            ]);
            DB::commit();
            return response()->json(['message' => 'Request download XLSX effective schedule has been created!', 'id' => $history->id]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create request download XLSX effective schedule',
                'file' => 'Controller : api/Specific/EffectiveScheduleController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }
}
