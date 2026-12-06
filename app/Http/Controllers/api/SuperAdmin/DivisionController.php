<?php

namespace App\Http\Controllers\api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\GetDivisionResource;
use App\Models\Division;
use App\Models\DivisionWorkTime;
use App\Models\Templete;
use App\Models\User;
use App\Models\WorkTime;
use App\Services\GenerateTemplete;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DivisionController extends Controller
{
    public function __construct(protected GenerateTemplete $templete) {}

    public function index(Request $request)
    {
        $division = Division::where('level_id', '!=', 1)->with('level', 'unit', 'position.user');
        if ($request->filled('search')) {
            $division = $division->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('level')) {
            $level = $request->level;
            $division = $division->whereHas('level', function ($q) use ($level) {
                $q->where('id', '=', $level);
            });
        }
        if ($request->filled('unit')) {
            $unit = $request->unit;
            $division = $division->whereHas('unit.unit', function ($q) use ($unit) {
                $q->where('id', '=', $unit);
            });
        }
        return GetDivisionResource::collection($division->paginate(6)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'name' => 'required|unique:divisions,name',
            'level' => 'required|exists:levels,id',
            'unit' => 'required|exists:units,id',
            'worktime' => 'required|exists:work_times,id',
            'description' => 'nullable|max:200'
        ], [
            'required' => 'The field :attribute require.',
            'unique' => ':attribute division name is already registered.',
            'exists' => 'The value of :attribute is not exist',
            'max' => 'maximum character length 100',
        ])->validate();
        DB::beginTransaction();
        try {
            $division = Division::create([
                'level_id' => $valid['level'],
                'name' => $valid['name'],
                'slug' => Str::slug($valid['name']),
                'description' => $valid['description']
            ]);
            $division->unit()->create([
                'unit_id' => $valid['unit']
            ]);
            $division->worktime()->create([
                'work_time_id' => $valid['worktime'],
                'work' => TRUE
            ]);
            $division->worktime()->create([
                'work_time_id' => $valid['worktime'],
                'work' => False
            ]);
            $user = Auth::user();
            $user->log()->create([
                'log' => 'Create new division ' . $division->name . ' at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Success create new division']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new division',
                'file' => 'Controller : api/SuperAdmin/DivisionController.php',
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
            'name' => 'required|unique:divisions,name,' . $id,
            'level' => 'required|exists:levels,id',
            'unit' => 'required|exists:units,id',
            'worktime' => 'required|exists:work_times,id',
            'description' => 'nullable|max:200'
        ], [
            'required' => 'The field :attribute require.',
            'unique' => ':attribute division name is already registered.',
            'exists' => 'The value of :attribute is not exist',
            'max' => 'maximum character length 100',
        ])->validate();
        DB::beginTransaction();
        try {
            $division = Division::where('id', '=', $id)->first();
            $worktime = DivisionWorkTime::where('division_id', '=', $division->id)->where('active', '=', TRUE)->with('worktime')->latest()->first();
            $division->update([
                'level_id' => $valid['level'],
                'name' => $valid['name'],
                'slug' => Str::slug($valid['name']),
                'description' => $valid['description']
            ]);
            $division->unit()->update([
                'unit_id' => $valid['unit']
            ]);
            if ($valid['worktime'] != $worktime->worktime->id) {
                $worktimes = DivisionWorkTime::where('division_id', '=', $division->id)->where('active', '=', TRUE)->get();
                foreach ($worktimes as $item) {
                    $item->update([
                        'active' => FALSE
                    ]);
                    $this->setfalsetemplete($item->id);
                }
                $division->worktime()->create([
                    'work_time_id' => $valid['worktime'],
                    'work' => TRUE
                ]);
                $division->worktime()->create([
                    'work_time_id' => $valid['worktime'],
                    'work' => False
                ]);
                $users = User::whereHas('divisionPosition.divisionPosition.division', function ($q) use ($division) {
                    $q->where('id', '=', $division->id);
                })->get();
                foreach ($users as $data) {
                    $this->templete->generateTemplate($data->id, $division->id);
                }
            }
            $user = Auth::user();
            $user->log()->create([
                'log' => 'Updated ' . $division->name . ' division at ' . today()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['message' => 'Success update division']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Update division',
                'file' => 'Controller : api/SuperAdmin/DivisionController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    private function setfalsetemplete($divisionWorkTimeID)
    {
        $templetes = Templete::where('division_work_time_id', '=', $divisionWorkTimeID)->get();
        foreach ($templetes as $templete) {
            $templete->update([
                'active' => FALSE
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $division = Division::where('id', '=', $id)->first();
        $name = $division->name;
        $division->delete();
        $user = Auth::user();
        $user->log()->create([
            'log' => 'Delete ' . $name . ' division at ' . now()
        ]);
        return response()->json(['message' => 'Success delete division']);
    }
}
