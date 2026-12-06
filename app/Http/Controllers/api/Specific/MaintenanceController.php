<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetMaintenanceResource;
use App\Models\AssignSupervisor;
use App\Models\BasicInformation;
use App\Models\UserDivisionPosition;
use App\Models\WorkOrderItemAssign;
use App\Models\WorkOrderResult;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function work($basic)
    {
        $basic = BasicInformation::where('id', '=', $basic)->with(['templete.user'])->first();
        if (!$basic) {
            return response()->json(['message' => 'Create basic information first!'], 409);
        }
        $assignuser = UserDivisionPosition::where('user_id', '=', $basic->templete->user->id)->first();
        if (!$assignuser) {
            return response()->json(['message' => 'User not assigned to any division position!'], 409);
        }
        $maintenances = WorkOrderItemAssign::whereDoesntHave('result')->where('user_division_position_id', '=', $assignuser->id)->with(['workOrderItem.item', 'workOrderItem.workorder.basic.templete.user', 'result'])->paginate(10)->withQueryString();
        return GetMaintenanceResource::collection($maintenances);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
        $valid = Validator::make($request->all(), [
            'note' => 'required|string|max:255',
        ], [
            'required' => 'The :attribute field is required.',
            'string' => 'The :attribute must be a string.',
            'max' => 'The :attribute must not exceed :max characters.',
        ])->validate();
        $maintenance = WorkOrderItemAssign::find($id);
        if (!$maintenance) {
            return response()->json(['message' => 'Work Order not found!'], 404);
        }
        if ($maintenance->status == 'done') {
            return response()->json(['message' => 'Work Order already done!'], 409);
        }
        if ($maintenance->status == 'pending') {
            return response()->json(['message' => 'Processing the work order first!'], 409);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $maintenance->update([
                'status' => 'done',
                'done_at' => now(),
            ]);
            $maintenance->result()->create([
                'notes' => $valid['note'],
            ]);
            $user->log()->create([
                'log' => 'Mark as done Work Order Maintenance at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Work Order Maintenance marked as done successfully!']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Done Maintenance',
                'file' => 'Controller : api/Specific/MaintenanceController.php',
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
    public function update(Request $request, $id)
    {
        $valid = Validator::make($request->all(), [
            'start' => 'required|date',
            'end' => 'required|date|after:start',
        ], [
            'required' => 'The :attribute field is required.',
            'date' => 'The :attribute must be a valid date.',
            'after' => 'The :attribute must be a date after :date.',
        ])->validate();
        $maintenance = WorkOrderItemAssign::find($id);
        if (!$maintenance) {
            return response()->json(['message' => 'Work Order not found!'], 404);
        }
        if ($maintenance->status == 'done') {
            return response()->json(['message' => 'Work Order already done!'], 409);
        }
        if ($maintenance->status == 'process') {
            return response()->json(['message' => 'Work Order already in process!'], 409);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $maintenance->update([
                'status' => 'process',
                'start_at' => $valid['start'],
                'end_at' => $valid['end'],
            ]);
            $user->log()->create([
                'log' => 'Starting Work Order Maintenance at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Work Order Maintenance started successfully!', 'start' => $valid['start'], 'end' => $valid['end']]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Start Maintenance',
                'file' => 'Controller : api/Specific/MaintenanceController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function done($id)
    {
        $maintenance = WorkOrderResult::find($id);
        if (!$maintenance) {
            return response()->json(['message' => 'Work Order not found!'], 404);
        }
        if ($maintenance->done_at) {
            return response()->json(['message' => 'Work Order already acknowledged!'], 409);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $spv = AssignSupervisor::where('user_id', '=', $user->id)->first();
            $maintenance->result()->update([
                'done_at' => now(),
                'assign_supervisor_id' => $spv->id,
            ]);
            $user->log()->create([
                'log' => 'Acknowledged Work Order Maintenance at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Work Order Maintenance acknowledged successfully!', 'date' => $maintenance->done_at]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Done Work Order Maintenance',
                'file' => 'Controller : api/Specific/MaintenanceController.php',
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
