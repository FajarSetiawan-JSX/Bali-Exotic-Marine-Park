<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetPurchaseOrderResource;
use App\Http\Resources\Specific\GetPurchaseOrdersResource;
use App\Models\AssignSupervisor;
use App\Models\Division;
use App\Models\PurchaseOrder;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $orders = PurchaseOrder::orderBy('created_at', 'desc')->with(['basic.templete.user', 'basic.date', 'spv', 'approve', 'purchaseitem']);
        if ($user->getlevel() == 2) {
            $orders = $orders->whereHas('spv', function ($q) use ($user) {
                $q->where('id', '=', $user->id);
            });
        }
        if ($user->getlevel() == 3) {
            $orders = $orders->whereHas('basic.templete.user', function ($q) use ($user) {
                $q->where('id', '=', $user->id);
            });
        }
        if ($request->filled('from') && $request->filled('to')) {
            $from = $request->from;
            $to = $request->to;
            $orders = $orders->whereHas('basic.date', function ($q) use ($from, $to) {
                $q->whereBetween('date', [$from, $to]);
            });
        }
        if ($request->filled('inventory')) {
            $orders = $orders->where('confirm', '=', 'confirmed')->whereDoesntHave('arrive');
        }
        return GetPurchaseOrdersResource::collection($orders->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'basic' => 'required|exists:basic_information,id',
            'type' => 'required|string|in:Addition,New',
            'supplier' => 'required|string',
            'item' => 'required_if:type,New|string|nullable',
            'item_id' => 'required_if:type,Addition|exists:items,id|nullable',
            'nominal' => 'required|numeric',
            'rekening' => 'required|string|max:24',
            'category' => 'required|string|in:Operational,Project,Loss and Break',
            'status' => 'required|string|in:Normal,Urgent,Incidental',
            'duration' => 'required|numeric|min:0',
            'remark' => 'nullable|string|max:200'
        ], [
            'required' => ':attribute is required.',
            'string' => ':attribute must be a string.',
            'numeric' => ':attribute must be a number.',
            'min' => ':attribute must be at least :min.',
            'max' => ':attribute may not exceed :max characters.',
            'in' => 'Invalid :attribute selected.',
            'exists' => ':attribute does not exist.',
            'required_if' => ':attribute is required when :other is :value.'
        ])->validate();
        $user = Auth::user();
        $d = $user->getdivision();
        $assign = AssignSupervisor::whereHas('division', function ($q) use ($d) {
            $q->where('name', '=', $d);
        })->with(['user'])->first();
        if (!$assign) {
            return response()->json(['message' => 'The division is not assign by supervisor yet'], 409);
        }
        DB::beginTransaction();
        try {
            $data = PurchaseOrder::create([
                'basic_information_id' => $valid['basic'],
                'spv_id' => $assign->user->id,
                'type' => $valid['type'],
                'supplier' => $valid['supplier'],
                'item' => $valid['item'],
                'nominal' => $valid['nominal'],
                'rekening' => $valid['rekening'],
                'category' => $valid['category'],
                'status' => $valid['status'],
                'duration' => $valid['duration'],
                'remark' => $valid['remark']
            ]);
            if ($data->type == 'Addition') {
                $data->purchaseitem()->create([
                    'item_id' => $valid['item_id']
                ]);
            }
            $data->load(['basic.templete.user', 'basic.date', 'spv', 'approve', 'purchaseitem']);
            $user->log()->create([
                'log' => 'create new purchase order at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetPurchaseOrderResource($data);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new purchase order',
                'file' => 'Controller : api/Specific/OrderController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function approve(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'id' => 'required|exists:purchase_orders,id',
            'confirm' => 'required|boolean',
            'note' => 'nullable|string|max:200'
        ], [
            'required' => ':attribute is required.',
            'exists' => ':attribute does not exist.',
            'boolean' => ':attribute must be a boolean.',
            'string' => ':attribute must be a string.',
            'max' => ':attribute may not exceed :max characters.'
        ])->validate();
        $data = PurchaseOrder::where('id', '=', $valid['id'])->first();
        if (!$data) {
            return response()->json(['message' => 'Purchase order ID not found!'], 403);
        }
        DB::beginTransaction();
        try {
            $data->approve()->create([
                'approved' => $valid['confirm'],
                'remark' => $valid['note']
            ]);
            $data->load(['basic.templete.user', 'basic.date', 'spv', 'approve', 'purchaseitem']);
            $user = Auth::user();
            $user->log()->create([
                'log' => $valid['confirm'] ? 'confirmed' : 'rejected' . ' purchase order at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetPurchaseOrdersResource($data);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Approve purchase order',
                'file' => 'Controller : api/Specific/OrderController.php',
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

    public function confirm(Request $request, $id)
    {
        $valid = Validator::make($request->all(), [
            'confirm' => 'required|boolean'
        ], [
            'required' => 'Confirm is required',
            'boolean' => 'Confirm type must be boolean'
        ])->validate();
        $data = PurchaseOrder::where('id', '=', $id)->first();
        if (!$data) {
            return response()->json(['message' => 'Confirm ID not found!'], 403);
        }
        DB::beginTransaction();
        try {
            $confir = $valid['confirm'] ? 'confirmed' : 'reject';
            $data->update([
                'confirm' => $confir,
                'confirm_at' => now()
            ]);
            $data->load(['basic.templete.user', 'basic.date', 'spv', 'arrive']);
            $user = Auth::user();
            $user->log()->create([
                'log' => $confir . ' purchase order at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetPurchaseOrderResource($data);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Confirm purchase order',
                'file' => 'Controller : api/Specific/OrderController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function arrive(Request $request, $id)
    {
        $valid = Validator::make($request->all(), [
            'basic' => 'required|exists:basic_information,id',
            'supplier' => 'required|string',
            'item' => 'required|string',
            'pcs' => 'required|numeric|min:1',
            'remark' => 'nullable|string|max:200',
            'price' => 'required|numeric',
            'img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ], [
            'required' => ':attribute is required.',
            'exists' => ':attribute does not exist.',
            'string' => ':attribute must be a string.',
            'numeric' => ':attribute must be a number.',
            'min' => ':attribute must be at least :min.',
            'max' => ':attribute may not exceed :max characters.',
            'image' => ':attribute must be a valid image.',
            'mimes' => ':attribute must be a JPG, JPEG, or PNG file.'
        ])->validate();
        $data = PurchaseOrder::where('id', '=', $id)->first();
        if (!$data) {
            return response()->json(['message' => 'Purchase order ID not found!'], 403);
        }
        DB::beginTransaction();
        try {
            $path = null;
            if ($request->hasFile('img')) {
                $path = $request->file('img')->store('receivingGood', 'public');
            }
            $data->arrive()->create([
                'basic_information_id' => $valid['basic'],
                'supplier' => $valid['supplier'],
                'item' => $valid['item'],
                'nominal' => $valid['price'],
                'pcs' => $valid['pcs'],
                'remark' => $valid['remark'],
                'img' => $path
            ]);
            $data->load(['basic.templete.user', 'basic.date', 'spv', 'arrive']);
            $user = Auth::user();
            $user->log()->create([
                'log' => 'Receiving good purchase order at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetPurchaseOrderResource($data);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Arrive purchase order',
                'file' => 'Controller : api/Specific/OrderController.php',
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

    public function inventory()
    {
        $orders = PurchaseOrder::whereDoesntHave('approve.arrive')->whereHas('approve', function ($q) {
            $q->where('approved', '=', TRUE);
        })->orderBy('created_at', 'desc')->with(['basic.templete.user', 'basic.date', 'spv', 'approve.arrive', 'purchaseitem']);
        return GetPurchaseOrdersResource::collection($orders->paginate(10)->withQueryString());
    }
}
