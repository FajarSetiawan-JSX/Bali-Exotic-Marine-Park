<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetCbcsResource;
use App\Models\AssignSupervisor;
use App\Models\Cbc;
use App\Models\CbcAcknowledged;
use App\Models\UserDivisionPosition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CbcController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cbcs = Cbc::orderBy('created_at', 'desc')->with(['basic.templete.user', 'basic.date', 'mammal', 'bloodCheck', 'approval.acknowledged']);
        return GetCbcsResource::collection($cbcs->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'basic' => 'required|exists:basic_information,id',
            'mamal' => 'required|integer|exists:mamals,id',
            'blood' => 'required|integer|exists:blood_checks,id',
            'rbc' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'hct' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'hgb' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mcv' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mch' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mchc' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'rdw' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'retic_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'retic' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'wbc' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'neu_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'lym_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mono_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'eos_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'baso_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'neu' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'lym' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mono' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'eos' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'baso' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'plt' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mpv' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'pdw' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'pct' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'note' => 'nullable|string',
            'img' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'required' => ':attribute is required',
            'exists' => ':attribute does not exist',
            'integer' => ':attribute must be an integer',
            'numeric' => ':attribute must be a number',
            'decimal' => ':attribute must have at most 2 decimal places',
            'min' => ':attribute must be at least 0',
            'max' => ':attribute exceeds the allowed maximum',
            'string' => ':attribute must be text',
            'file' => ':attribute must be a valid file',
            'mimes' => ':attribute must be a JPG, JPEG, PNG, or PDF file',
            'img.max' => 'Image must not exceed 2 MB',
        ])->validate();
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $path = null;
            if ($request->hasFile('img')) {
                $path = $request->file('img')->store('cbc', 'public');
            }
            Cbc::create([
                'basic_information_id' => $valid['basic'],
                'mammal_id' => $valid['mamal'],
                'blood_check_id' => $valid['blood'],
                'rbc' => $valid['rbc'],
                'hct' => $valid['hct'],
                'hgb' => $valid['hgb'],
                'mcv' => $valid['mcv'],
                'mch' => $valid['mch'],
                'mchc' => $valid['mchc'],
                'rdw' => $valid['rdw'],
                'retic_percent' => $valid['retic_percent'],
                'retic' => $valid['retic'],
                'wbc' => $valid['wbc'],
                'neu_percent' => $valid['neu_percent'],
                'lym_percent' => $valid['lym_percent'],
                'mono_percent' => $valid['mono_percent'],
                'eos_percent' => $valid['eos_percent'],
                'baso_percent' => $valid['baso_percent'],
                'neu' => $valid['neu'],
                'lym' => $valid['lym'],
                'mono' => $valid['mono'],
                'eos' => $valid['eos'],
                'baso' => $valid['baso'],
                'plt' => $valid['plt'],
                'mpv' => $valid['mpv'],
                'pdw' => $valid['pdw'],
                'pct' => $valid['pct'],
                'note' => $valid['note'] ?? null,
                'img' => $path
            ]);
            $user->log()->create([
                'log' => 'create new CBC report at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['message' => 'CBC report created successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new CBC report',
                'file' => 'Controller : api/Specific/CbcController.php',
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
        $valid = Validator::make($request->all(), [
            'mamal' => 'required|integer|exists:mamals,id',
            'blood' => 'required|integer|exists:blood_checks,id',
            'rbc' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'hct' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'hgb' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mcv' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mch' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mchc' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'rdw' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'retic_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'retic' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'wbc' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'neu_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'lym_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mono_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'eos_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'baso_percent' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'neu' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'lym' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mono' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'eos' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'baso' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'plt' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'mpv' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'pdw' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'pct' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'note' => 'nullable|string',
            'img' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'remove_img' => 'sometimes|boolean',
        ], [
            'required' => ':attribute is required',
            'exists' => ':attribute does not exist',
            'integer' => ':attribute must be an integer',
            'numeric' => ':attribute must be a number',
            'decimal' => ':attribute must have at most 2 decimal places',
            'min' => ':attribute must be at least 0',
            'max' => ':attribute exceeds the allowed maximum',
            'string' => ':attribute must be text',
            'file' => ':attribute must be a valid file',
            'mimes' => ':attribute must be a JPG, JPEG, PNG, or PDF file',
            'img.max' => 'Image must not exceed 2 MB',
        ])->validate();

        $cbc = Cbc::find($id);
        if (!$cbc) {
            return response()->json(['message' => 'CBC report not found'], 404);
        }

        $old = $cbc->img;
        $img = $old;
        $newImg = null;
        if ($request->hasFile('img')) {
            $newImg = $request->file('img')->store('cbc', 'public');
            if (!$newImg) {
                Log::error([
                    'title' => 'Update CBC report',
                    'file' => 'Controller : api/Specific/CbcController.php',
                    'pesan' => 'Failed to store CBC image',
                ]);
                return response()->json(['message' => 'Server Error'], 500);
            }
            $img = $newImg;
        } elseif ($request->boolean('remove_img')) {
            $img = null;
        }

        DB::beginTransaction();
        try {
            $cbc->update([
                'mammal_id' => $valid['mamal'],
                'blood_check_id' => $valid['blood'],
                'rbc' => $valid['rbc'],
                'hct' => $valid['hct'],
                'hgb' => $valid['hgb'],
                'mcv' => $valid['mcv'],
                'mch' => $valid['mch'],
                'mchc' => $valid['mchc'],
                'rdw' => $valid['rdw'],
                'retic_percent' => $valid['retic_percent'],
                'retic' => $valid['retic'],
                'wbc' => $valid['wbc'],
                'neu_percent' => $valid['neu_percent'],
                'lym_percent' => $valid['lym_percent'],
                'mono_percent' => $valid['mono_percent'],
                'eos_percent' => $valid['eos_percent'],
                'baso_percent' => $valid['baso_percent'],
                'neu' => $valid['neu'],
                'lym' => $valid['lym'],
                'mono' => $valid['mono'],
                'eos' => $valid['eos'],
                'baso' => $valid['baso'],
                'plt' => $valid['plt'],
                'mpv' => $valid['mpv'],
                'pdw' => $valid['pdw'],
                'pct' => $valid['pct'],
                'note' => $valid['note'] ?? null,
                'img' => $img,
            ]);
            Auth::user()->log()->create([
                'log' => 'updated CBC report at ' . now()->format('d-m-Y')
            ]);
            if ($old && $old !== $img) {
                Storage::disk('public')->delete($old);
            }
            DB::commit();
            return response()->json(['message' => 'CBC report updated successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            if ($newImg && !Storage::disk('public')->delete($newImg)) {
                Log::warning([
                    'title' => 'Delete uncommitted CBC image',
                    'file' => 'Controller : api/Specific/CbcController.php',
                    'image' => $newImg,
                ]);
            }
            Log::error([
                'title' => 'Update CBC report',
                'file' => 'Controller : api/Specific/CbcController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function approve($id)
    {
        $cbc = Cbc::find($id);
        if (!$cbc) {
            return response()->json(['message' => 'Cbc report not found'], 404);
        }
        if ($cbc->approval) {
            return response()->json(['message' => 'Cbc report already approved'], 409);
        }
        $user = Auth::user();
        $userDivisionPosition = UserDivisionPosition::where('user_id', $user->id)->first();
        $assign = AssignSupervisor::whereHas('division', function ($query) use ($user) {
            $query->where('name', '=', $user->getdivision());
        })->first();
        if (!$assign) {
            return response()->json(['message' => 'Your division is not yet being overseen by a supervisor. Please contact the admin.'], 403);
        }
        DB::beginTransaction();
        try {
            $approval = $cbc->approval()->create([
                'user_division_position_id' => $userDivisionPosition->id,
                'approve' => true
            ]);
            $approval->acknowledged()->create([
                'spv_id' => $assign->id,
                'acknowledged' => false
            ]);
            $cbc->load(['basic.templete.user', 'basic.date', 'mammal', 'bloodCheck', 'approval.acknowledged']);
            $user->log()->create([
                'log' => 'approved Cbc report at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetCbcsResource($cbc);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Approve Cbc report',
                'file' => 'Controller : api/Specific/CbcController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function acknowledged($id)
    {
        $acknowledged = CbcAcknowledged::find($id);
        if (!$acknowledged) {
            return response()->json(['message' => 'Cbc report not found'], 404);
        }
        if ($acknowledged->acknowledged) {
            return response()->json(['message' => 'Cbc report already acknowledged'], 409);
        }
        $cbc = Cbc::whereHas('approval.acknowledged', function ($query) use ($acknowledged) {
            $query->where('id', $acknowledged->id);
        })->first();
        if(!$cbc) {
            return response()->json(['message' => 'Cbc report not found'], 404);
        }
        $user = Auth::user();
        DB::beginTransaction();
        try {
            $acknowledged->update([
                'acknowledged' => true
            ]);
            $cbc->load(['basic.templete.user', 'basic.date', 'mammal', 'bloodCheck', 'approval.acknowledged']);
            $user->log()->create([
                'log' => 'acknowledged Cbc report at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetCbcsResource($cbc);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Acknowledge Cbc report',
                'file' => 'Controller : api/Specific/CbcController.php',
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
