<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetWorkordersResource;
use App\Models\AssignSupervisor;
use App\Models\Division;
use App\Models\User;
use App\Models\WorkOrder;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class WorkorderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $workorders = WorkOrder::orderBy('created_at', 'desc')->with(['spv', 'basic.templete.user']);
        if ($request->filled('from') & $request->filled('to')) {
            $from = $request->from;
            $to = $request->to;
            $workorders = $workorders->whereHas('basic.date', function ($q) use ($from, $to) {
                $q->whereBetween('date', [$from, $to]);
            });
        }
        if ($user->getlevel() == 2) {
            $workorders = $workorders->whereHas('basic.templete.divisionworktime.division.assign', function ($q) use ($user) {
                $q->where('user_id', '=', $user->id);
            });
        }
        if ($user->getlevel() == 3) {
            $workorders = $workorders->whereHas('basic.templete.user', function ($q) use ($user) {
                $q->where('id', '=', $user->id);
            });
        }
        if ($request->filled('division')) {
            $division = $request->division;
            $workorders = $workorders->whereHas('basic.templete.divisionworktime.division', function ($q) use ($division) {
                $q->where('name', '=', $division);
            });
        }
        return GetWorkordersResource::collection($workorders->paginate(6)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'basic' => 'required|exists:basic_information,id',
            'item' => 'required|exists:items,id',
            'qty' => 'required|numeric|min:1',
            'status' => 'required|in:Ganti,Maintenance,Penambahan',
            'remark' => 'nullable|string|max:200',
            'img' => 'nullable|mimes:png,jpg,jpeg|max:2048'
        ], [
            'required' => ':attribute is required.',
            'exists' => ':attribute is invalid.',
            'string' => ':attribute must be a string.',
            'numeric' => ':attribute must be a numeric.',
            'min' => ':attribute min 1',
            'in' => ':attribute is invalid.',
            'max' => ':attribute maximum is 2MB for images and 200 characters for text.',
            'mimes' => ':attribute must be a PNG, JPG, or JPEG file.',
        ])->validate();
        $user = Auth::user();
        $division = Division::where('name', '=', $user->getdivision())->first();
        $assign = AssignSupervisor::where('division_id', '=', $division->id)->with(['user'])->first();
        if (!$assign) {
            return response()->json(['message' => 'The division is not assigned by Supervisor!'], 409);
        }
        DB::beginTransaction();
        try {
            $path = null;
            if ($request->hasFile('img')) {
                $path = $request->file('img')->store('workorder', 'public');
            }
            $data = WorkOrder::create([
                'basic_information_id' => $valid['basic'],
                'spv_id' => $assign->user->id,
                'status' => $valid['status'],
                'remark' => $valid['remark'],
                'img' => $path
            ]);
            $data->item()->create([
                'item_id' => $valid['item'],
                'quantity' => $valid['qty']
            ]);
            $data->load('spv', 'basic.templete.user');
            $user->log()->create([
                'log' => 'create new work order at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['data' => $data]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new work order',
                'file' => 'Controller : api/Specific/WorkorderController.php',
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
            'item' => 'required|exists:items,id',
            'qty' => 'required|numeric|min:1',
            'status' => 'required|in:Ganti,Maintenance,Penambahan',
            'remark' => 'nullable|string|max:200',
            'img' => 'nullable|mimes:png,jpg,jpeg|max:2048'
        ], [
            'required' => ':attribute is required.',
            'exists' => ':attribute is invalid.',
            'string' => ':attribute must be a string.',
            'numeric' => ':attribute must be a numeric.',
            'min' => ':attribute min 1',
            'in' => ':attribute is invalid.',
            'max' => ':attribute maximum is 2MB for images and 200 characters for text.',
            'mimes' => ':attribute must be a PNG, JPG, or JPEG file.',
        ])->validate();
        $data = WorkOrder::where('id', '=', $id)->first();
        if (!$data) {
            return response()->json(['message' => 'Work Order ID not found!'], 404);
        }
        if ($data->confirm == 'confirmed' || $data->confirm == 'reject') {
            return response()->json(['message' => 'Work Order has been ' . $data->confirm . '!'], 409);
        }
        DB::beginTransaction();
        try {
            $old = $data->img;
            $path = null;
            if ($request->hasFile('img')) {
                $path = $request->file('img')->store('workorder', 'public');
            }
            $data->update([
                'status' => $valid['status'],
                'remark' => $valid['remark'],
                'img' => $path
            ]);
            $data->item()->update([
                'item_id' => $valid['item'],
                'quantity' => $valid['qty']
            ]);
            if ($old) {
                Storage::disk('public')->delete($old);
            }
            $user = Auth::user();
            $user->log()->create([
                'log' => 'update the work order at' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['data' => $data]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Update work order',
                'file' => 'Controller : api/Specific/WorkorderController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function confirm(Request $request, $id)
    {
        $data = WorkOrder::where('id', '=', $id)->first();
        if (!$data) {
            return response()->json(['message' => 'Work Order ID not found!'], 404);
        }
        $valid = Validator::make($request->all(), [
            'confirm' => 'required|boolean',
            'facility' => $request->confirm && $data->status == 'Maintenance'
                ? 'required|exists:user_division_positions,id'
                : 'nullable|exists:user_division_positions,id'
        ], [
            'confirm.required' => 'confirm is required',
            'facility.required' => 'facility is required',
            'boolean' => 'Input must be an boolean'
        ])->validate();
        if ($data->confirm == 'confirmed' || $data->confirm == 'reject') {
            return response()->json(['message' => 'Work Order has been ' . $data->confirm . '!'], 409);
        }
        DB::beginTransaction();
        try {
            $confir = $valid['confirm'] ? 'confirmed' : 'reject';
            $data->update([
                'confirm' => $confir,
                'confirm_at' => now()
            ]);
            $facility = null;
            if ($confir == 'confirmed' && $data->status == 'Maintenance' && $valid['facility']) {
                $officer = $data->item->assign()->create([
                    'user_division_position_id' => $valid['facility']
                ]);
                $facility = $officer->userDivisionPosition->user->name;
            }
            $user = Auth::user();
            $user->log()->create([
                'log' => 'change the work order status to ' . $confir . ' at' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['data' => $data, 'date' => $data->confirm_at, 'facility' => $facility]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Confirmation work order',
                'file' => 'Controller : api/Specific/WorkorderController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = WorkOrder::where('id', '=', $id)->first();
        if (!$data) {
            return response()->json(['message' => 'Work Order ID not found!'], 404);
        }
        DB::beginTransaction();
        try {
            if ($data->img) {
                Storage::disk('public')->delete($data->img);
            }
            $data->delete();
            $user = Auth::user();
            $user->log()->create([
                'log' => 'delete work order at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['data' => $data]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Delete work order',
                'file' => 'Controller : api/Specific/WorkorderController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }
}
