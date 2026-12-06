<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetPoolPlansResource;
use App\Models\PoolPlan;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PoolPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $poolplans = PoolPlan::orderBy('created_at', 'desc')->with(['basic.templete.user', 'basic.date', 'pool']);
        if ($request->filled('from') && $request->filled('to')) {
            $from = $request->from;
            $to = $request->to;
            $poolplans = $poolplans->whereHas('basic.date', function ($q) use ($from, $to) {
                $q->whereBetween('date', [$from, $to]);
            });
        }
        return GetPoolPlansResource::collection($poolplans->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'basic' => 'required|exists:basic_information,id',
            'pool' => 'required|exists:pools,id',
            'chlorine' => 'required|numeric',
            'soda' => 'required|numeric',
            'hcl' => 'required|numeric',
            'caption' => 'nullable|string',
        ], [
            'required' => 'The :attribute field is required.',
            'exists' => 'The selected :attribute is invalid.',
            'numeric' => 'The :attribute must be a number.',
            'string' => 'The :attribute must be a string.',
        ])->validate();
        DB::beginTransaction();
        try {
            $data = PoolPlan::create([
                'basic_information_id' => $valid['basic'],
                'pool_id' => $valid['pool'],
                'chlorine' => $valid['chlorine'],
                'sodaAsh' => $valid['soda'],
                'hcl' => $valid['hcl'],
                'additional' => $valid['caption'] ?? null,
            ]);
            $data->load(['basic.templete.user', 'basic.date', 'pool']);
            $user = Auth::user();
            $user->log()->create([
                'log' => 'create new purchase order at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetPoolPlansResource($data);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new pool plan',
                'file' => 'Controller : api/Specific/PoolPlanController.php',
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
