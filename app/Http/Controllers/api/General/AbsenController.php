<?php

namespace App\Http\Controllers\api\General;

use App\Http\Controllers\Controller;
use App\Http\Resources\General\GetAbsencesResource;
use App\Models\Absen;
use App\Models\AbsenceApprove;
use App\Models\AssignSupervisor;
use App\Models\Schedule;
use App\Models\User;
use App\Models\UserDivisionPosition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AbsenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $absences = Absen::with(['schedule.templete.user', 'schedule.templete.templetetime.time', 'schedule.date', 'reason', 'approve.acknowledged'])->orderBy('created_at', 'desc');
        if ($user->getlevel() === 3 && $user->getposition() !== 'Admin HRD') {
            if($user->getrole() == 'Head'){
                $absences = $absences->whereHas('schedule.templete.user.divisionPosition.divisionPosition.division', function ($query) use ($user) {
                    $query->where('name', '=', $user->getdivision());
                });
            }else{
                $absences = $absences->whereHas('schedule.templete.user', function ($query) use ($user) {
                    $query->where('id', '=', $user->id);
                });
            }
        }
        if($user->getlevel() === 2){
            $absences = $absences->whereHas('schedule.templete.user.divisionPosition.divisionPosition.division.assign', function ($query) use ($user) {
                $query->where('user_id', '=', $user->id);
            });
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
        if($schedule->date->date < date('Y-m-d')){
            return response()->json(['message' => 'You cannot submit an absence for a past schedule.'], 400);
        }
        $headdivision = UserDivisionPosition::whereHas('divisionPosition.position', function ($query){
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
