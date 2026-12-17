<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\General\GetBasicInformationResource;
use App\Http\Resources\General\GetBasicInformationsResource;
use App\Models\AssignSupervisor;
use App\Models\BasicInformation;
use App\Models\BasicInformationApproval;
use App\Models\Date;
use App\Models\Division;
use App\Models\Templete;
use App\Models\UserDivisionPosition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BasicInformationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $now = now();
        $startMonth = $now->copy()->subMonths(2)->format('Y-m');
        $endMonth = $now->format('Y-m');
        $basics = BasicInformation::where('done', true)->whereHas('date.month', function ($q) use ($startMonth, $endMonth) {
            $q->whereBetween('month', [$startMonth, $endMonth]);
        })->orderBy('updated_at', 'desc')->with(['date', 'templete.user', 'templete.templetetime.time', 'additional', 'division', 'approval.acknowledged']);
        $user = Auth::user();
        if ($user->getlevel() == 2) {
            $basics = $basics->whereHas('division.assign', function ($q) use ($user) {
                $q->where('user_id', '=', $user->id);
            });
        }
        if ($user->getlevel() == 3) {
            $basics = $basics->whereHas('division', function ($q) use ($user) {
                $q->where('name', '=', $user->getdivision());
            });
        }
        if ($request->filled('division')) {
            $basics = $basics->whereHas('division', function ($q) use ($request) {
                $q->where('name', '=', $request->division);
            });
        }
        if ($request->filled('approval') && $request->approval == 'approve') {
            $basics = $basics->whereHas('approval', function ($q) {
                $q->where('approved', '=', true);
            });
        }
        if ($request->filled('approval') && $request->approval == 'waiting') {
            $basics = $basics->whereDoesntHave('approval');
        }
        if ($request->filled('acknowledged') && $request->acknowledged == 'acknowledged') {
            $basics = $basics->whereHas('approval.acknowledged', function ($q) {
                $q->where('acknowledged', '=', true);
            });
        }
        if ($request->filled('acknowledged') && $request->acknowledged == 'waiting') {
            $basics = $basics->whereDoesntHave('approval.acknowledged');
        }
        return GetBasicInformationsResource::collection($basics->paginate(10)->withQueryString());
    }

    public function my(Request $request)
    {
        $request->validate([
            'filter' => 'nullable|in:This Week,This Month,3 Months',
        ]);
        $user = Auth::user();
        $now = now();
        $startDate = $now->copy()->subMonths(3);
        if ($request->filled('filter')) {
            if ($request->input('filter') === 'This Week') {
                $startDate = $now->copy()->startOfWeek();
            } elseif ($request->input('filter') === 'This Month') {
                $startDate = $now->copy()->startOfMonth();
            }
        }
        $basics = BasicInformation::whereBetween('created_at', [$startDate, $now])->orderBy('created_at', 'desc')->whereHas('templete', function ($q) use ($user) {
            $q->where('user_id', '=', $user->id);
        })->with(['date', 'division', 'templete.user', 'templete.templetetime.time', 'additional', 'visitor']);
        return GetBasicInformationResource::collection($basics->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'templete' => 'required|exists:templetes,id',
            'handover' => 'required|boolean',
            'detail' => 'nullable|string|max:200'
        ], [
            'required' => ':attribute is required',
            'exists' => 'Templete does not exist',
            'boolean' => 'handover must be boolean',
            'string' => 'Detail must be string',
            'max' => 'Detail text is 200 characters length max'
        ])->validate();
        $user = Auth::user();
        $division = Division::where('name', '=', $user->getdivision())->first();
        $date = Date::where('date', '=', now()->format('Y-m-d'))->first();
        if (!$date) {
            return response()->json(['message' => 'No Schedule available'], 409);
        }
        $cek = BasicInformation::where('date_id', '=', $date->id)->where('templete_id', '=', $valid['templete'])->where('division_id', '=', $division->id);
        if ($cek->exists()) {
            return response()->json(['message' => 'Basic Information today is already exist'], 409);
        }
        DB::beginTransaction();
        try {
            $basic = $date->basic()->create([
                'division_id' => $division->id,
                'templete_id' => $valid['templete'],
                'handover' => $valid['handover']
            ]);
            if ($valid['detail']) {
                $basic->additional()->create([
                    'detail' => $valid['detail']
                ]);
            }
            $basic->load(['date', 'division', 'templete.user', 'templete.templetetime.time', 'additional', 'visitor']);
            $user->log()->create([
                'log' => $user->name .  ' Create new basic information at ' . $date->date
            ]);
            DB::commit();
            return new GetBasicInformationResource($basic);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new abasic information',
                'file' => 'Controller : api/Specific/BasicInformationController.php',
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

    public function done($id)
    {
        $basic = BasicInformation::where('id', '=', $id)->with(['templete.user'])->first();
        if (!$basic) {
            return response()->json(['message' => 'Basic Information not found'], 404);
        }
        $basic->update([
            'done' => true
        ]);
        if ($basic->templete->user->getrole() == 'Head') {
            $divisionposition = UserDivisionPosition::where('user_id', '=', $basic->templete->user->id)->first();
            $basic->approval()->create([
                'user_division_position_id' => $divisionposition->id,
                'approved' => true,
            ]);
        }
        $basic->templete->user->log()->create([
            'log' => 'Mark basic information at ' . now() . ' is done'
        ]);
        return response()->json(['message' => 'Success']);
    }

    public function approve($id)
    {
        $basic = BasicInformation::where('id', '=', $id)->with(['templete.user'])->first();
        if (!$basic) {
            return response()->json(['message' => 'Basic Information not found'], 404);
        }
        if($basic?->approval){
            return response()->json(['message' => 'Basic Information already approved'], 409);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $divisionposition = UserDivisionPosition::where('user_id', '=', $user->id)->first();
            $basic->approval()->create([
                'user_division_position_id' => $divisionposition->id,
                'approved' => true,
            ]);
            $basic->load(['date', 'templete.user', 'templete.templetetime.time', 'additional', 'division', 'approval.acknowledged']);
            $user->log()->create([
                'log' => 'Approve ' . $basic->templete->user->name . ' basic information at ' . now()->format('Y-m-d')
            ]);
            DB::commit();
            return new GetBasicInformationsResource($basic);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Approve basic information',
                'file' => 'Controller : api/Specific/BasicInformationController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function acknowledged($id)
    {
        $approval = BasicInformationApproval::where('id', '=', $id)->with(['basicInformation.templete.user'])->first();
        if (!$approval) {
            return response()->json(['message' => 'Basic Information not found'], 404);
        }
        if($approval?->acknowledged){
            return response()->json(['message' => 'Basic Information already acknowledged'], 409);
        }
        $basic = BasicInformation::whereHas('approval', function ($q) use ($approval) {
            $q->where('id', '=', $approval->id);
        })->with(['templete.user'])->first();
        if (!$basic) {
            return response()->json(['message' => 'Basic Information not found'], 404);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $assignSupervisor = AssignSupervisor::where('user_id', '=', $user->id)->whereHas('division', function ($q)use ($basic) {
                $q->where('name', '=', $basic->templete->user->getdivision());
            })->first();
            $approval->acknowledged()->create([
                'spv_id' => $assignSupervisor->id,
                'acknowledged' => true,
            ]);
            $basic->load(['date', 'templete.user', 'templete.templetetime.time', 'additional', 'division', 'approval.acknowledged']);
            $user->log()->create([
                'log' => 'Acknowledged ' . $basic->templete->user->name . ' basic information at ' . now()->format('Y-m-d')
            ]);
            DB::commit();
            return new GetBasicInformationsResource($basic);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Approve basic information',
                'file' => 'Controller : api/Specific/BasicInformationController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
