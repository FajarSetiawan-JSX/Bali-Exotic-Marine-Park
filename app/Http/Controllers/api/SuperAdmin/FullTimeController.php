<?php

namespace App\Http\Controllers\api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\GetFullTimeResource;
use App\Models\DivisionWorkTime;
use App\Models\Templete;
use App\Models\Time;
use App\Models\User;
use App\Models\WorkTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FullTimeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $time = Time::whereHas('worktime', function ($query) {
            $query->where('name', '=', 'Full Time');
        })->get();
        return GetFullTimeResource::collection($time);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'name' => 'required|string|unique:times,name',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i|after:start',
            'break_start' => 'required|date_format:H:i',
            'break_end' => 'required|date_format:H:i|after:break_start'
        ], [
            'name.unique' => 'A time entry with this name already exists.',
            'start.date_format' => 'Start time format is invalid.',
            'end.date_format' => 'End time format is invalid.',
            'end.after' => 'End time must be later than start time.',
            'break_start.date_format' => 'Break start format is invalid.',
            'break_end.date_format' => 'Break end format is invalid.',
            'break_end.after' => 'Break end time must be later than break start time.',
        ])->validate();
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $fulltime = WorkTime::where('name', '=', 'Full Time')->first();
            $time = $fulltime->time()->create([
                'name' => $valid['name'],
                'slug' => Str::slug($valid['name']),
                'start' => $valid['start'],
                'end' => $valid['end'],
                'break_start' => $valid['break_start'],
                'break_end' => $valid['break_end']
            ]);
            $divisionworktimes = DivisionWorkTime::where('work_time_id', '=', $fulltime->id)->where('work', true)->where('active', true)->with('division')->get();
            foreach ($divisionworktimes as $divisionworktime) {
                $this->generatetemplete($divisionworktime, $time);
            }
            $user->log()->create([
                'log' => 'Add division to full time at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Success create new user']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Add division to full time',
                'file' => 'Controller : api/SuperAdmin/FullTimeController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }
    private function generatetemplete(DivisionWorkTime $divisionworktime, Time $time): void
    {
        $users = User::whereHas('divisionPosition.divisionPosition.division', function ($query) use ($divisionworktime) {
            $query->where('id', '=', $divisionworktime->division_id);
        })->get();
        foreach ($users as $user) {
            $templete = $user->templete()->create([
                'name' => $time->name,
                'division_work_time_id' => $divisionworktime->id,
                'active' => true
            ]);
            $templete->templetetime()->create([
                'time_id' => $time->id,
            ]);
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
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
