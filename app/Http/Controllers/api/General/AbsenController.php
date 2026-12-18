<?php

namespace App\Http\Controllers\api\General;

use App\Http\Controllers\Controller;
use App\Http\Resources\General\GetAbsencesResource;
use App\Jobs\ProcessDownloadAbsencePDF;
use App\Jobs\ProcessDownloadAbsenceXLSX;
use App\Models\Absen;
use App\Models\AbsenceAcknowledged;
use App\Models\AbsenceApprove;
use App\Models\AssignSupervisor;
use App\Models\JobHistory;
use App\Models\Schedule;
use App\Models\User;
use App\Models\UserDivisionPosition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AbsenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $absences = Absen::with(['schedule.templete.user', 'schedule.templete.templetetime.time', 'schedule.date', 'reason', 'approve.acknowledged'])->orderBy('created_at', 'desc');
        if ($user->getlevel() === 3 && $user->getposition() !== 'Admin HRD') {
            if ($user->getrole() == 'Head') {
                $absences = $absences->whereHas('schedule.templete.user.divisionPosition.divisionPosition.division', function ($query) use ($user) {
                    $query->where('name', '=', $user->getdivision());
                });
            } else {
                $absences = $absences->whereHas('schedule.templete.user', function ($query) use ($user) {
                    $query->where('id', '=', $user->id);
                });
            }
        }
        if ($user->getlevel() === 2) {
            $absences = $absences->whereHas('schedule.templete.user.divisionPosition.divisionPosition.division.assign', function ($query) use ($user) {
                $query->where('user_id', '=', $user->id);
            });
        }
        if ($request->filled('search')) {
            $absences = $absences->whereHas('schedule.templete.user', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('month')) {
            $absences = $absences->whereHas('schedule.date.month', function ($query) use ($request) {
                $query->where('id', '=', $request->month);
            });
        }
        if ($request->filled('division')) {
            $absences = $absences->whereHas('schedule.templete.divisionworktime.division', function ($query) use ($request) {
                $query->where('id', '=', $request->division);
            });
        }
        if ($request->filled('approval')) {
            if ($request->approval == 'Approve') {
                $absences = $absences->whereHas('approve', function ($query) {
                    $query->where('approve', true);
                });
            }
            if ($request->approval == 'Waiting') {
                $absences = $absences->whereDoesntHave('approve');
            }
        }
        if ($request->filled('acknowledged')) {
            if ($request->acknowledged == 'Acknowledged') {
                $absences = $absences->whereHas('approve.acknowledged', function ($query) {
                    $query->where('acknowledged', true);
                });
            }
            if ($request->acknowledged == 'Waiting') {
                $absences = $absences->whereHas('approve.acknowledged', function ($query) {
                    $query->where('acknowledged', null);
                });
            }
        }
        return GetAbsencesResource::collection($absences->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'schedule' => 'required|exists:schedules,id',
            'reason' => 'required|exists:reasons,id',
            'additional' => 'nullable|max:100',
            'img' => 'nullable|file|mimes:jpg,jpeg,png|max:2048'
        ], [
            'required' => ':attribute is required.',
            'string' => ':attribute must be text.',
            'exists' => ':attribute does not exist.',
            'max' => 'maximal 2MB',
            'file' => ':attribute must be file.',
            'mimes' => ':attribute must be jpg, jpeg or png',
        ])->validate();
        $cek = Absen::where('schedule_id', '=', $valid['schedule'])->first();
        if ($cek) {
            return response()->json(['message' => 'You have already submitted an absence for this schedule.'], 409);
        }
        $schedule = Schedule::where('id', '=', $valid['schedule'])->with(['templete.user', 'date'])->first();
        if ($schedule->date->date < date('Y-m-d')) {
            return response()->json(['message' => 'You cannot submit an absence for a past schedule.'], 400);
        }
        $headdivision = UserDivisionPosition::whereHas('divisionPosition.position', function ($query) {
            $query->where('name', '=', 'Head');
        })->whereHas('divisionPosition.division', function ($query) use ($schedule) {
            $query->where('name', '=', $schedule->templete->user->getdivision());
        })->first();
        if (!$headdivision) {
            return response()->json(['message' => 'Please select your division head first! Contact the super admin.'], 409);
        }
        DB::beginTransaction();
        try {
            $user = User::where('id', '=', $schedule->templete->user->id)->first();
            $path = null;
            if ($request->hasFile('img')) {
                $path = $request->file('img')->store('absen', 'public');
            }
            $absen = Absen::create([
                'schedule_id' => $valid['schedule'],
                'reason_id' => $valid['reason'],
                'information' => $valid['additional'],
                'img' => $path
            ]);
            $approve = AbsenceApprove::create([
                'absens_id' => $absen->id,
                'user_division_position_id' => $headdivision->id,
            ]);
            if ($user->getrole() == 'Head') {
                $approve->update([
                    'approve' => true,
                ]);
                $assignspv = AssignSupervisor::whereHas('division', function ($query) use ($schedule) {
                    $query->where('name', '=', $schedule->templete->user->getdivision());
                })->first();
                if ($assignspv) {
                    $approve->acknowledged()->create([
                        'spv_id' => $assignspv->id,
                    ]);
                }
            }
            $schedule->load(['templete.user', 'templete.user.divisionPosition.divisionPosition.division', 'templete.templetetime.time', 'reschedulefrom.approve', 'reschedulefrom.to.templete.user', 'reschedulefrom.to.templete.templetetime.time', 'rescheduleto.approve', 'rescheduleto.from.templete.user', 'rescheduleto.from.templete.templetetime.time', 'date.schedule.absen.reason', 'date.schedule.absen.approve.acknowledged']);
            $user->log()->create([
                'log' => $user->name .  'Create not absence at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['message' => 'Success create new not attendence', 'data' => $schedule]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new absen',
                'file' => 'Controller : api/General/AbsenController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function approve(Request $request, $id)
    {
        $approve = AbsenceApprove::where('id', '=', $id)->first();
        $absence = Absen::whereHas('approve', function ($query) use ($id) {
            $query->where('id', '=', $id);
        })->first();
        if (!$approve) {
            return response()->json(['message' => 'Absence approval not found.'], 404);
        }
        if ($approve->approve) {
            return response()->json(['message' => 'Absence has already been approved.'], 409);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $approve->update([
                'approve' => true,
            ]);
            $assignspv = AssignSupervisor::whereHas('division', function ($query) use ($absence) {
                $query->where('name', '=', $absence->schedule->templete->user->getdivision());
            })->first();
            if ($assignspv) {
                $approve->acknowledged()->create([
                    'spv_id' => $assignspv->id,
                ]);
            }
            $user->log()->create([
                'log' => 'Approve absence at ' . now()->format('d-m-Y')
            ]);
            $absence->load(['schedule.templete.user', 'schedule.templete.templetetime.time', 'schedule.date', 'reason', 'approve.acknowledged']);
            DB::commit();
            return new GetAbsencesResource($absence);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Approve absen',
                'file' => 'Controller : api/General/AbsenController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function acknowledged(Request $request, $id)
    {
        $acknowledged = AbsenceAcknowledged::where('id', '=', $id)->first();
        $absence = Absen::whereHas('approve.acknowledged', function ($query) use ($id) {
            $query->where('id', '=', $id);
        })->first();
        if (!$acknowledged) {
            return response()->json(['message' => 'Absence acknowledgment not found.'], 404);
        }
        if ($acknowledged->acknowledged) {
            return response()->json(['message' => 'Absence has already been acknowledged.'], 409);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $acknowledged->update([
                'acknowledged' => true,
            ]);
            $user->log()->create([
                'log' => 'Acknowledge absence at ' . now()->format('d-m-Y')
            ]);
            $absence->load(['schedule.templete.user', 'schedule.templete.templetetime.time', 'schedule.date', 'reason', 'approve.acknowledged']);
            DB::commit();
            return new GetAbsencesResource($absence);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Approve absen',
                'file' => 'Controller : api/General/AbsenController.php',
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
                'name' => 'Process Download Absence PDF',
                'queue' => 'download_absence_pdf',
                'status' => 'pending',
                'action' => 'download',
                'type' => 'pdf',
                'started_at' => null,
                'completed_at' => null,
                'path' => null,
            ]);
            $jobId = Queue::connection('database')->pushOn(
                'download_absence_pdf',
                new ProcessDownloadAbsencePDF($user, $valid['month'], $history->id)
            );
            $history->update([
                'job_id' => $jobId,
            ]);
            $user->log()->create([
                'log' => 'Request download PDF absence.',
            ]);
            DB::commit();
            return response()->json(['message' => 'Request download PDF absence has been created!', 'id' => $history->id]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create request download PDF absence',
                'file' => 'Controller : api/General/AbsenceController.php',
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
                'name' => 'Process Download Absence XLSX',
                'queue' => 'download_absence_xlsx',
                'status' => 'pending',
                'action' => 'download',
                'type' => 'xlsx',
                'started_at' => null,
                'completed_at' => null,
                'path' => null,
            ]);
            $jobId = Queue::connection('database')->pushOn(
                'download_absence_xlsx',
                new ProcessDownloadAbsenceXLSX($user, $valid['month'], $history->id)
            );
            $history->update([
                'job_id' => $jobId,
            ]);
            $user->log()->create([
                'log' => 'Request download XLSX absence.',
            ]);
            DB::commit();
            return response()->json(['message' => 'Request download XLSX absence has been created!', 'id' => $history->id]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create request download XLSX absence',
                'file' => 'Controller : api/General/AbsenceController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }
}
