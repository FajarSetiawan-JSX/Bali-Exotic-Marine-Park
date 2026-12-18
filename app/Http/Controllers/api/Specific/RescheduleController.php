<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\General\GetReschedulesResource;
use App\Models\AssignSupervisor;
use App\Models\Reason;
use App\Models\Reschedule;
use App\Models\RescheduleAcknowledged;
use App\Models\RescheduleApprove;
use App\Models\Schedule;
use App\Models\UserDivisionPosition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class RescheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(request $request)
    {
        $user = Auth::user();
        $division = $user->getdivision();
        $reschedules = Reschedule::with(['from.templete.user', 'from.date', 'to.templete.user', 'to.date', 'approve.acknowledged']);
        if ($user->getlevel() === 3 && $user->getposition() !== 'Admin HRD') {
            if($user->getrole() === 'Head'){
                $reschedules = $reschedules->whereHas('from.templete.user.divisionPosition.divisionPosition.division', function ($query) use ($division) {
                    $query->where('name', '=', $division);
                });
            }else{
                $reschedules = $reschedules->whereHas('from.templete.user', function ($query) use ($user) {
                    $query->where('user_id', '=', $user->id);
                });
            }
        }
        if ($user->getlevel() === 2) {
            $reschedules = $reschedules->whereHas('from.templete.user.divisionPosition.divisionPosition.division.assign', function ($query) use ($user) {
                $query->where('user_id', '=', $user->id);
            });
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $reschedules = $reschedules->whereHas('from.templete.user', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            });
        }
        if ($request->filled('filterapproval')) {
            $filterapproval = $request->filterapproval;
            if ($filterapproval === 'Approve') {
                $reschedules = $reschedules->whereHas('approve', function ($query) {
                    $query->where('approve', '=', 'approved');
                });
            } elseif ($filterapproval === 'Waiting') {
                $reschedules = $reschedules->whereHas('approve', function ($query) {
                    $query->whereNull('approve');
                });
            } elseif ($filterapproval === 'Rejected') {
                $reschedules = $reschedules->whereHas('approve', function ($query) {
                    $query->where('approve', '=', 'rejected');
                });
            }
        }
        if ($request->filled('filteracknowled')) {
            $filteracknowled = $request->filteracknowled;
            if ($filteracknowled === 'Acknowledged') {
                $reschedules = $reschedules->whereHas('approve.acknowledged', function ($query) {
                    $query->where('acknowledged', '=', true);
                });
            } elseif ($filteracknowled === 'Waiting') {
                $reschedules = $reschedules->whereHas('approve', function ($query) {
                    $query->where('approve', '=', 'approved');
                })->whereDoesntHave('approve.acknowledged');
            }
        }
        if ($request->filled('filterdivision')) {
            $filterdivision = $request->filterdivision;
            $reschedules = $reschedules->whereHas('from.templete.user.divisionPosition.divisionPosition.division', function ($query) use ($filterdivision) {
                $query->where('id', '=', $filterdivision);
            });
        }
        if ($request->filled('filtermonth')) {
            $filtermonth = $request->filtermonth;
            $reschedules = $reschedules->whereHas('from.date.month', function ($query) use ($filtermonth) {
                $query->where('id', '=', $filtermonth);
            });
        }
        return GetReschedulesResource::collection($reschedules->orderBy('created_at', 'desc')->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'from' => ['required', 'exists:schedules,id'],
            'to' => ['required', 'exists:schedules,id'],
            'reason' => ['nullable', 'string', 'max:255'],
        ], [
            'required' => 'The :attribute field is required.',
            'exists' => 'The selected :attribute is invalid.',
            'string' => 'The :attribute must be a string.',
            'max' => 'The :attribute may not be greater than :max characters.',
        ])->validate();
        $from = Schedule::where('id', '=', $valid['from'])->with(['templete.user'])->first();
        $to = Schedule::where('id', '=', $valid['to'])->with(['templete.user'])->first();
        if ($from->date->date > $to->date->date) {
            return response()->json(['message' => 'The "to" schedule date must be after the "from" schedule date.'], 422);
        }
        if ($from->date->date < now()->format('Y-m-d')) {
            return response()->json(['message' => 'The "from" schedule date must be today or in the future.'], 422);
        }
        $headdivision = UserDivisionPosition::whereHas('divisionPosition.position', function ($query) use ($from) {
            $query->where('name', '=', 'Head');
        })->whereHas('divisionPosition.division', function ($query) use ($from) {
            $query->where('name', '=', $from->templete->user->getdivision());
        })->first();
        if (!$headdivision) {
            return response()->json(['message' => 'Please select your division head first! Contact the super admin.'], 409);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $reason = Reason::where('involving', true)->first();
            $reschedule = Reschedule::create([
                'from_schedule_id' => $from->id,
                'to_schedule_id' => $to->id,
                'reason_id' => $reason->id,
                'note' => $request->reason,
            ]);
            $approve = RescheduleApprove::create([
                'reschedule_id' => $reschedule->id,
                'user_division_position_id' => $headdivision->id,
            ]);
            if ($from->templete->user->getrole() == 'Head') {
                $approve->update([
                    'approve' => 'approved',
                ]);
                $assignspv = AssignSupervisor::whereHas('division', function ($query) use ($from) {
                    $query->where('name', '=', $from->templete->user->getdivision());
                })->first();
                if ($assignspv) {
                    $approve->acknowledged()->create([
                        'spv_id' => $assignspv->id,
                    ]);
                }
            }
            $user->log()->create([
                'log' => 'create new request submission reschedule at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['message' => 'Submission reschedule created successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new request submission reschedule',
                'file' => 'Controller : api/Specific/RescheduleController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function approve(Request $request, $id)
    {
        $valid = Validator::make($request->all(), [
            'approve' => ['required', 'in:approved,rejected'],
        ], [
            'required' => 'The :attribute field is required.',
            'in' => 'The selected :attribute is invalid.',
        ])->validate();
        $user = Auth::user();
        $approval = RescheduleApprove::where('reschedule_id', '=', $id)->with(['reschedule.from.templete.user'])->first();
        if (!$approval) {
            return response()->json(['message' => 'Reschedule approval not found'], 404);
        }
        if ($approval->approve !== null) {
            return response()->json(['message' => 'Reschedule request has been approved or rejected'], 409);
        }
        $division = $approval->reschedule->from->templete->user->getdivision();
        $assignspv = AssignSupervisor::whereHas('division', function ($query) use ($division) {
            $query->where('name', '=', $division);
        })->first();
        if (!$assignspv) {
            return response()->json(['message' => 'Your division is not yet supervised by a supervisor.'], 409);
        }
        DB::beginTransaction();
        try {
            $approval->update([
                'approve' => $valid['approve'],
            ]);
            $approval->acknowledged()->create([
                'spv_id' => $assignspv->id,
            ]);
            $reschedule = Reschedule::where('id', '=', $approval->reschedule_id)->firstOrFail();
            $reschedule->load(['from.templete.user', 'from.date', 'to.templete.user', 'to.date', 'approve.acknowledged']);
            $user->log()->create([
                'log' => $valid['approve'] . ' request submission reschedule at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetReschedulesResource($reschedule);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Approve request submission reschedule',
                'file' => 'Controller : api/Specific/RescheduleController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function acknowledged($id)
    {
        $user = Auth::user();
        $acknowledged = RescheduleAcknowledged::findorFail($id);
        if ($acknowledged->acknowledged) {
            return response()->json(['message' => 'Reschedule request has been acknowledged'], 409);
        }
        DB::beginTransaction();
        try {
            $acknowledged->update([
                'acknowledged' => true,
            ]);
            $reschedule = Reschedule::whereHas('approve.acknowledged', function ($query) use ($id) {
                $query->where('id', '=', $id);
            })->firstOrFail();
            $reschedule->load(['from.templete.user', 'from.date', 'to.templete.user', 'to.date', 'approve.acknowledged']);
            $user->log()->create([
                'log' => 'Acknowledge request submission reschedule at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetReschedulesResource($reschedule);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Acknowledge request submission reschedule',
                'file' => 'Controller : api/Specific/RescheduleController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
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
