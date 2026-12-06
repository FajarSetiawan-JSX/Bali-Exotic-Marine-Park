<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Models\BookingAssign;
use App\Models\Sales;
use App\Models\TaskMM;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class SalesController extends Controller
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
            'product' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
            'booking' => 'required|exists:task_m_m_s,id'
        ], [
            'required' => ':attribute is required.',
            'exists' => ':attribute does not exist.',
            'numeric' => ':attribute must be a number.',
            'min' => ':attribute must be at least :min.',
        ])->validate();
        $sales = Sales::where('task_mm_id', '=', $valid['booking'])->where('product_id', '=', $valid['product']);
        if ($sales->exists()) {
            return response()->json(['message' => 'The product has been added'], 409);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $assign = TaskMM::where('id', '=', $valid['booking'])->first();
            $data = $assign->sales()->create([
                'product_id' => $valid['product'],
                'quantity' => $valid['quantity']
            ]);
            $data = [
                'id' => $data->id,
                'quantity' => $data->quantity,
                'product' => $data->product->name,
                'price' => $data->product->price
            ];
            $user->log()->create([
                'log' => 'create new sales at ' . now()
            ]);
            DB::commit();
            return response()->json(['data' => $data]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new sales',
                'file' => 'Controller : api/Specific/SalesController.php',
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
            'product' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
        ], [
            'required' => ':attribute is required.',
            'exists' => ':attribute does not exist.',
            'numeric' => ':attribute must be a number.',
            'min' => ':attribute must be at least :min.',
        ])->validate();
        $sales = Sales::where('id', '=', $id)->first();
        if (!$sales) {
            return response()->json(['message' => 'Sales item not found.'], 404);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $sales->update([
                'product_id' => $valid['product'],
                'quantity' => $valid['quantity']
            ]);
            $user->log()->create([
                'log' => 'update sales item at ' . now()
            ]);
            DB::commit();
            return response()->json(['data' => $sales]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Update sales',
                'file' => 'Controller : api/Specific/SalesController.php',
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
        $sales = Sales::where('id', '=', $id)->first();
        if (!$sales) {
            return response()->json(['message' => 'Sales item not found.'], 404);
        }
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $sales->delete();
            $user->log()->create([
                'log' => 'delete sales item at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Success deleted sales item.']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Delete sales',
                'file' => 'Controller : api/Specific/SalesController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }
}
