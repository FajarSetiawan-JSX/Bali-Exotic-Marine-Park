<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetBookingAssignbyAWFResource;
use App\Models\BookingAssignAWF;
use App\Models\TaskAWF;
use App\Models\UserDivisionPosition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BookingOrderAssignAWFController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function assign($division)
    {
        $orders = BookingAssignAWF::whereHas('order.booking', function ($q) {
            $q->where('activity', '=', now()->format('Y-m-d'));
        })->with(['assignto', 'assignmm', 'order.booking']);
        if ($division == 'AWF') {
            $user = Auth::user();
            $divisionposition = UserDivisionPosition::where('user_id', '=', $user->id)->first();
            $orders = $orders->whereHas('assignto', function ($q) use ($divisionposition) {
                $q->where('user_division_position_id', '=', $divisionposition->id);
            });
        }
        return GetBookingAssignbyAWFResource::collection($orders->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'officer' => 'required|exists:user_division_positions,id',
            'max' => 'nullable|numeric',
            'orders' => 'array|min:1',
            'orders.*' => 'required|exists:booking_orders,id'
        ], [
            'required' => ':attribute wajib diisi.',
            'exists' => ':attribute tidak valid atau tidak ditemukan.',
            'numeric' => ':attribute harus berupa angka.',
            'array' => ':attribute harus berupa array.',
            'min' => ':attribute minimal :min.',
        ])->validate();
        if (!empty($valid['max']) && count($valid['orders']) > $valid['max']) {
            return response()->json(['message' => 'the number of tickets exceeds the program capacity'], 409);
        }
        $user = Auth::user();
        $divisionposition = UserDivisionPosition::where('user_id', '=', $user->id)->first();
        DB::beginTransaction();
        try {
            foreach ($valid['orders'] as $order) {
                $data = BookingAssignAWF::create([
                    'booking_order_id' => $order,
                    'user_division_position_id' => $divisionposition->id
                ]);
                $data->assignto()->create([
                    'user_division_position_id' => $valid['officer']
                ]);
            }
            $user->log()->create([
                'log' => 'Assign booking order to staff at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Success create new booking assign AWF.']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new booking order assign AWF',
                'file' => 'Controller : api/Specific/BookingOrderAssignAWFController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function handle(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'id' => 'required|exists:task_a_w_f_s,id',
            'normal' => 'required|boolean',
            'caption' => 'nullable|string|max:255',
        ], [
            'required' => ':attribute is required.',
            'exists' => ':attribute is not valid or not found.',
            'boolean' => ':attribute must be true or false.',
            'string' => ':attribute must be a string.',
            'max' => ':attribute may not be greater than :max characters.',
        ])->validate();
        $user = Auth::user();
        DB::beginTransaction();
        try {
            $task = TaskAWF::findOrFail($valid['id']);
            $task->update([
                'done' => true,
                'normal' => $valid['normal'],
                'note' => $valid['caption'] ?? null,
            ]);
            $user->log()->create([
                'log' => 'Complete handle guest from booking at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Success complete handle booking assign AWF.']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Complete handle booking assign AWF',
                'file' => 'Controller : api/Specific/BookingOrderAssignAWFController.php',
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
