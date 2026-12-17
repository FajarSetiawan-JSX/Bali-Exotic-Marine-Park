<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetChimestriesResource;
use App\Models\AssignSupervisor;
use App\Models\Cbc;
use App\Models\Chimestry;
use App\Models\ChimestryAcknowledged;
use App\Models\UserDivisionPosition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ChimestryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $chimestry = Chimestry::orderBy('created_at', 'desc')->with(['basic.templete.user', 'basic.date', 'mammal', 'bloodCheck', 'approval.acknowledged']);
        return GetChimestriesResource::collection($chimestry->paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'basic' => 'required|integer|exists:basic_information,id',
            'mamal' => 'required|integer|exists:mamals,id',
            'blood' => 'required|integer|exists:blood_checks,id',
            'alb' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'alp' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'alt' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'amy' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'tbil' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'bun' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'ca' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'phos' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'cre' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'glu' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'na_plus' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'k_plus' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'tp' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'glob' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'hem' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'lip' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'ict' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'note' => 'nullable|string',
            'img' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'required' => ':attribute is required',
            'exists' => ':attribute is invalid',
            'string' => ':attribute must be a string.',
            'integer' => ':attribute must be an integer.',
            'numeric' => ':attribute must be a number.',
            'decimal' => ':attribute must have at most 2 decimal places.',
            'min' => ':attribute must be at least 0.',
            'max' => ':attribute exceeds the allowed maximum.',
            'file' => ':attribute must be a valid file.',
            'mimes' => ':attribute must be a JPG, JPEG, PNG, or PDF',
            'img.max' => 'Image must not exceed 2 MB.',
        ], [
            'basic' => 'Basic Information',
            'mamal' => 'Mammal',
            'blood' => 'Type',
            'alb' => 'Albumin (ALB)',
            'alp' => 'Alkaline Phosphatase (ALP)',
            'alt' => 'Alanine Aminotransferase (ALT)',
            'amy' => 'Amylase (AMY)',
            'tbil' => 'Total Bilirubin (TBIL)',
            'bun' => 'Blood Urea Nitrogen (BUN)',
            'ca' => 'Calcium (CA)',
            'phos' => 'Phosphorus (PHOS)',
            'cre' => 'Creatinine (CRE)',
            'glu' => 'Glucose (GLU)',
            'na_plus' => 'Sodium (Na+)',
            'k_plus' => 'Potassium (K+)',
            'tp' => 'Total Protein (TP)',
            'glob' => 'Globulin (GLOB)',
            'hem' => 'Hemoglobin (HEM)',
            'lip' => 'Lipemia (LIP)',
            'ict' => 'Icterus (ICT)',
            'note' => 'Additional Note',
            'img' => 'Attachment',
        ])->validate();
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $path = null;
            if ($request->hasFile('img')) {
                $path = $request->file('img')->store('chimestry', 'public');
            }
            Chimestry::create([
                'basic_information_id' => $valid['basic'],
                'mammal_id' => $valid['mamal'],
                'blood_check_id' => $valid['blood'],
                'alb' => $valid['alb'],
                'alp' => $valid['alp'],
                'alt' => $valid['alt'],
                'amy' => $valid['amy'],
                'tbil' => $valid['tbil'],
                'bun' => $valid['bun'],
                'ca' => $valid['ca'],
                'phos' => $valid['phos'],
                'cre' => $valid['cre'],
                'glu' => $valid['glu'],
                'na_plus' => $valid['na_plus'],
                'k_plus' => $valid['k_plus'],
                'tp' => $valid['tp'],
                'glob' => $valid['glob'],
                'hem' => $valid['hem'],
                'lip' => $valid['lip'],
                'ict' => $valid['ict'],
                'note' => $valid['note'] ?? null,
                'img' => $path
            ]);
            $user->log()->create([
                'log' => 'create new Chimestry report at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['message' => 'Chimestry report created successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new Chimestry report',
                'file' => 'Controller : api/Specific/ChimestryController.php',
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
            'mamal' => 'required|integer|exists:mamals,id',
            'blood' => 'required|integer|exists:blood_checks,id',
            'alb' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'alp' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'alt' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'amy' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'tbil' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'bun' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'ca' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'phos' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'cre' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'glu' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'na_plus' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'k_plus' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'tp' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'glob' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'hem' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'lip' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'ict' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'note' => 'nullable|string',
            'img' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'remove_img' => 'sometimes|boolean',
        ], [
            'required' => ':attribute is required',
            'exists' => ':attribute is invalid',
            'integer' => ':attribute must be an integer.',
            'numeric' => ':attribute must be a number.',
            'decimal' => ':attribute must have at most 2 decimal places.',
            'min' => ':attribute must be at least 0.',
            'max' => ':attribute exceeds the allowed maximum.',
            'string' => ':attribute must be a string.',
            'file' => ':attribute must be a valid file.',
            'mimes' => ':attribute must be a JPG, JPEG, PNG, or PDF.',
            'img.max' => 'Image must not exceed 2 MB.',
        ])->validate();

        $chimestry = Chimestry::find($id);
        if (!$chimestry) {
            return response()->json(['message' => 'Chimestry report not found'], 404);
        }
        if ($chimestry->approval) {
            return response()->json(['message' => 'Approved Chimestry reports cannot be edited'], 409);
        }

        $old = $chimestry->img;
        $img = $old;
        $newImg = null;
        if ($request->hasFile('img')) {
            $newImg = $request->file('img')->store('chimestry', 'public');
            if (!$newImg) {
                Log::error([
                    'title' => 'Update Chimestry report',
                    'file' => 'Controller : api/Specific/ChimestryController.php',
                    'pesan' => 'Failed to store Chimestry image',
                ]);
                return response()->json(['message' => 'Server Error'], 500);
            }
            $img = $newImg;
        } elseif ($request->boolean('remove_img')) {
            $img = null;
        }

        DB::beginTransaction();
        try {
            $chimestry->update([
                'mammal_id' => $valid['mamal'],
                'blood_check_id' => $valid['blood'],
                'alb' => $valid['alb'],
                'alp' => $valid['alp'],
                'alt' => $valid['alt'],
                'amy' => $valid['amy'],
                'tbil' => $valid['tbil'],
                'bun' => $valid['bun'],
                'ca' => $valid['ca'],
                'phos' => $valid['phos'],
                'cre' => $valid['cre'],
                'glu' => $valid['glu'],
                'na_plus' => $valid['na_plus'],
                'k_plus' => $valid['k_plus'],
                'tp' => $valid['tp'],
                'glob' => $valid['glob'],
                'hem' => $valid['hem'],
                'lip' => $valid['lip'],
                'ict' => $valid['ict'],
                'note' => $valid['note'] ?? null,
                'img' => $img,
            ]);
            Auth::user()->log()->create([
                'log' => 'updated Chimestry report at ' . now()->format('d-m-Y')
            ]);
            if ($old && $old !== $img) {
                Storage::disk('public')->delete($old);
            }
            DB::commit();
            return response()->json(['message' => 'Chimestry report updated successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            if ($newImg && !Storage::disk('public')->delete($newImg)) {
                Log::warning([
                    'title' => 'Delete uncommitted Chimestry image',
                    'file' => 'Controller : api/Specific/ChimestryController.php',
                    'image' => $newImg,
                ]);
            }
            Log::error([
                'title' => 'Update Chimestry report',
                'file' => 'Controller : api/Specific/ChimestryController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function approve($id)
    {
        $chimestry = Chimestry::find($id);
        if (!$chimestry) {
            return response()->json(['message' => 'Chimestry report not found'], 404);
        }
        if ($chimestry->approval) {
            return response()->json(['message' => 'Chimestry report already approved'], 409);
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
            $approval = $chimestry->approval()->create([
                'user_division_position_id' => $userDivisionPosition->id,
                'approve' => true
            ]);
            $approval->acknowledged()->create([
                'spv_id' => $assign->id,
                'acknowledged' => false
            ]);
            $chimestry->load(['basic.templete.user', 'basic.date', 'mammal', 'bloodCheck', 'approval.acknowledged']);
            $user->log()->create([
                'log' => 'approved Chimestry report at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetChimestriesResource($chimestry);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Approve Chimestry report',
                'file' => 'Controller : api/Specific/ChimestryController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function acknowledged($id)
    {
        $acknowledged = ChimestryAcknowledged::find($id);
        if (!$acknowledged) {
            return response()->json(['message' => 'Chimestry report not found'], 404);
        }
        if ($acknowledged->acknowledged) {
            return response()->json(['message' => 'Chimestry report already acknowledged'], 409);
        }
        $chimestry = Chimestry::whereHas('approval.acknowledged', function ($query) use ($acknowledged) {
            $query->where('id', $acknowledged->id);
        })->first();
        if(!$chimestry) {
            return response()->json(['message' => 'Chimestry report not found'], 404);
        }
        $user = Auth::user();
        DB::beginTransaction();
        try {
            $acknowledged->update([
                'acknowledged' => true
            ]);
            $chimestry->load(['basic.templete.user', 'basic.date', 'mammal', 'bloodCheck', 'approval.acknowledged']);
            $user->log()->create([
                'log' => 'acknowledged Chimestry report at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return new GetChimestriesResource($chimestry);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Acknowledge Chimestry report',
                'file' => 'Controller : api/Specific/ChimestryController.php',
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
