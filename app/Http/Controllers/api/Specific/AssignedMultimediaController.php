<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetBookingAssignbyMMResource;
use App\Models\BookingAssignMultimedia;
use App\Models\TaskMM;
use App\Models\UserDivisionPosition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AssignedMultimediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $bookings = TaskMM::whereHas('bookingAssignMultimedia.assignAWF.order.booking', function ($query) {
            $query->where('activity', '=', now()->format('Y-m-d'));
        })->with(['bookingAssignMultimedia.assignAWF.order.booking', 'bookingAssignMultimedia.assignAWF.order.program.program', 'sales']);
        return GetBookingAssignbyMMResource::collection($bookings->paginate(10)->withQueryString());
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
            'orders.*' => 'required|exists:booking_assign_a_w_f_s,id'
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
                $data = BookingAssignMultimedia::create([
                    'booking_assign_awf_id' => $order,
                    'user_division_position_id' => $divisionposition->id,
                ]);
                $data->taskMM()->create([
                    'user_division_position_id' => $valid['officer'],
                ]);
            }
            $user->log()->create([
                'log' => 'Assign booking order to staff at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Success create new booking assign Multimedia Staff.']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new booking order assign Multimedia Staff',
                'file' => 'Controller : api/Specific/AssignedMultimediaController.php',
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
    public function update($id)
    {
        $user = Auth::user();
        $data = TaskMM::findOrFail($id);
        DB::beginTransaction();
        try {
            $data->update([
                'done' => true,
            ]);
            $user->log()->create([
                'log' => 'Mark as done booking order to staff at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Success mark as done booking assign Multimedia Staff.']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Mark as done booking order assign Multimedia Staff',
                'file' => 'Controller : api/Specific/AssignedMultimediaController.php',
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
