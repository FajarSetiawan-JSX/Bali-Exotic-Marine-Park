<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetPoolreportResource;
use App\Http\Resources\Specific\GetPoolreportsResource;
use App\Models\WaterQuality;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PoolReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $poolreports = WaterQuality::orderBy('created_at', 'desc')->with(['basic.date', 'basic.templete.user', 'pool']);
        if ($request->filled('from') && $request->filled('to')) {
            $from = $request->from;
            $to = $request->to;
            $poolreports = $poolreports->whereHas('basic.date', function ($q) use ($from, $to) {
                $q->whereBetween('date', [$from, $to]);
            });
        }
        return GetPoolreportsResource::collection($poolreports->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'basic' => 'required|exists:basic_information,id',
            'pool' => 'required|exists:pools,id',
            'time' => 'required|date_format:H:i',
            'ph' => 'required|numeric',
            'c' => 'numeric|nullable',
            'ppt' => 'required|numeric',
            'chlorine' => 'numeric|nullable',
            'alkalinitas' => 'numeric|nullable',
            'orp' => 'required|numeric',
            'caption' => 'nullable|string|max:200'
        ], [
            'required' => ':attribute is required.',
            'exists' => ':attribute is invalid.',
            'date_format' => ':attribute must use the HH:MM time format.',
            'numeric' => ':attribute must be a number.',
            'string' => ':attribute must be a string.',
            'max' => ':attribute may not exceed :max characters.'
        ])->validate();
        DB::beginTransaction();
        try {
            $data = WaterQuality::create([
                'basic_information_id' => $valid['basic'],
                'pool_id' => $valid['pool'],
                'time' => $valid['time'],
                'ph' => $valid['ph'],
                'celcius' => $valid['c'],
                'sanalitas' => $valid['ppt'],
                'chlorine' => $valid['chlorine'],
                'alkalinitas' => $valid['alkalinitas'],
                'orp' => $valid['orp'],
                'additional' => $valid['caption']
            ]);
            $data->load(['basic.templete.user', 'basic.date', 'pool']);
            $user = Auth::user();
            $user->log()->create([
                'log' => 'create new purchase order at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetPoolreportResource($data);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new pool report',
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
