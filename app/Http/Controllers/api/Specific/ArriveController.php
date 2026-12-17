<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Item;
use App\Models\PurchaseOrderApproval;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ArriveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'basic' => 'required|exists:basic_information,id',
            'purchase_order_approval_id' => 'required|exists:purchase_order_approvals,id',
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
        $data = PurchaseOrderApproval::where('id', '=', $valid['purchase_order_approval_id'])->with(['purchaseOrder.basic.templete.user'])->first();
        if (!$data) {
            return response()->json(['message' => 'Purchase order arrival ID not found!'], 403);
        }
        DB::beginTransaction();
        try {
            $path = null;
            if ($request->hasFile('img')) {
                $path = $request->file('img')->store('receivingGood', 'public');
            }
            $data->arrive()->create([
                'basic_information_id' => $valid['basic'],
                'nominal' => $valid['price'],
                'pcs' => $valid['pcs'],
                'remark' => $valid['remark'],
                'img' => $path
            ]);
            if($data->purchaseOrder->type == 'Addition' && $data->purchaseOrder?->purchaseitem) {
                $item = Item::where('id', '=', $data->purchaseOrder->purchaseitem->item_id)->first();
                $total = $item->total + $valid['pcs'];
                $item->update([
                    'total' => $total
                ]);
            }else{
                $division = Division::where('name', '=', $data->purchaseOrder->basic->templete->user->getdivision())->first();
                if($division){
                    $division->item()->create([
                        'name' => $data->purchaseOrder->item,
                        'slug' => Str::slug($data->purchaseOrder->item),
                        'category' => 'Peralatan',
                        'total' => $valid['pcs'],
                    ]);
                }
            }
            $user = Auth::user();
            $user->log()->create([
                'log' => 'Receiving good purchase order at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['message' => 'Receiving good purchase order successfully created']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create Arrive Purchase Order Error',
                'file' => 'Controller : api/Specific/ArriveController.php',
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
