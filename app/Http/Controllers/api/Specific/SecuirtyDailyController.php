<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Specific\GetPatrolsResource;
use App\Models\Answer;
use App\Models\AnswerSheet;
use App\Models\PatrolArea;
use App\Models\PatrolSection;
use App\Models\Section;
use App\Models\SheetApproval;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SecuirtyDailyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $patrols = AnswerSheet::whereHas('patrolarea')->with(['basicinformation.templete.user', 'patrolarea.answer.question', 'approval'])->orderBy('created_at', 'desc');
        $user = Auth::user();
        if ($user->getlevel() == 3 && $user->getrole() != 'Head') {
            $patrols = $patrols->whereHas('basicinformation.templete.user', function ($q) use ($user) {
                $q->where('id', '=', $user->id);
            });
        }
        if ($request->filled('from') && $request->filled('to')) {
            $patrols = $patrols->whereDate('created_at', '>=', $request->from)->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('search')) {
            $cari = $request->search;
            $patrols = $patrols->whereHas('basicinformation.templete.user', function ($q) use ($cari) {
                $q->where('name', 'like', '%' . $cari . '%');
            });
        }
        return GetPatrolsResource::collection($patrols->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'basic' => 'required|exists:basic_information,id',
            'area' => 'required|exists:areas,id',
            'sheet' => 'required|array|min:1',
            'sheet.*.question_id' => 'required|exists:questions,id',
            'sheet.*.type' => 'required|in:Checklist,Text,Upload',
            'sheet.*.required' => 'boolean|required',
            'sheet.*.answer' => Rule::forEach(function ($value, $attribute, $data) {
                $required = filter_var(
                    $data['required'] ?? false,
                    FILTER_VALIDATE_BOOLEAN
                ) ? 'required' : 'nullable';

                return match ($data['type'] ?? null) {
                    'Checklist' => "$required|in:Normal,Abnormal",
                    'Text' => "$required|string|max:5000",
                    'Upload' => "$required|file|mimes:jpg,jpeg,png,pdf|max:2048",
                    default => 'nullable',
                };
            }),
        ], [
            'required' => ':attribute is required.',
            'exists' => 'Selected :attribute is invalid.',
            'array' => ':attribute must be an array.',
            'min' => ':attribute must contain at least :min items.',
            'in' => ':attribute has an invalid value.',
            'boolean' => ':attribute must be true or false.',
            'string' => ':attribute must be a string.',
            'max' => ':attribute may not exceed :max characters.',
            'file' => ':attribute must be a valid file.',
            'mimes' => ':attribute must be a file of type: :values.',
            'sheet.*.question_id.required' => 'Question is required.',
            'sheet.*.question_id.exists' => 'Selected question is invalid.',
            'sheet.*.type.required' => 'Question type is required.',
            'sheet.*.type.in' => 'Question type is invalid.',
            'sheet.*.required.required' => 'Question requirement status is required.',
            'sheet.*.required.boolean' => 'Question requirement status must be true or false.',
            'sheet.*.answer.required' => 'This question must be answered.',
            'sheet.*.answer.in' => 'Answer must be Normal or Abnormal.',
            'sheet.*.answer.string' => 'Answer must be text.',
            'sheet.*.answer.max' => 'Answer may not exceed 5000 characters.',
            'sheet.*.answer.file' => 'Answer must be a valid file.',
            'sheet.*.answer.mimes' => 'File must be JPG, JPEG, PNG, or PDF.',
        ])->validate();
        $answer = Answer::whereHas('area', function ($q) use ($valid) {
            $q->where('area_id', $valid['area'])->whereHas('answersheet', function ($query) use ($valid) {
                $query->where('basic_information_id', '=', $valid['basic']);
            });
        })->exists();
        if ($answer) {
            return response()->json(['message' => 'Patrols areas already exist.'], 409);
        }
        DB::beginTransaction();
        try {
            $date = now()->format('d-m-Y');
            $sheet = AnswerSheet::firstOrCreate([
                'basic_information_id' => $valid['basic'],
            ]);
            $patrolArea = $sheet->patrolarea()->create([
                'area_id' => $valid['area'],
                'check' => TRUE,
            ]);
            foreach ($valid['sheet'] as $item) {
                $answer = Answer::create([
                    'answer_sheet_id' => $sheet->id,
                    'patrol_area_id' => $patrolArea->id,
                    'question_id' => $item['question_id'],
                    'answer_checklist' => null,
                    'answer_text' => null,
                    'answer_img' => null,
                ]);
                if ($item['type'] === 'Upload') {
                    if (!empty($item['answer'])) {
                        $path = $item['answer']->store('patrols/' . $date, 'public');
                        $answer->update([
                            'answer_img' => $path,
                        ]);
                    }
                } elseif ($item['type'] === 'Text') {
                    $answer->update([
                        'answer_text' => $item['answer'] ?? null,
                    ]);
                } elseif ($item['type'] === 'Checklist') {
                    $answer->update([
                        'answer_checklist' => match ($item['answer'] ?? null) {
                            'Normal' => true,
                            'Abnormal' => false,
                            default => null,
                        },
                    ]);
                }
            }
            $user = Auth::user();
            $user->log()->create([
                'log' => 'create new security patrol report for ' . $patrolArea->area->name . ' at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['area' => $valid['area'], 'message' => 'Patrols created successfully.']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new Security Patrol',
                'file' => 'Controller : api/Specific/SecurityDailyController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function acknowled($id)
    {
        $data = AnswerSheet::find($id);
        if (!$data) {
            return response()->json(['message' => 'Patrol not found!'], 404);
        }
        $user = Auth::user();
        DB::beginTransaction();
        try {
            $data->update([
                'approved' => TRUE
            ]);
            $user->log()->create([
                'log' => 'Mark as acknowledged security patrol at ' . now()->format('d-m-Y')
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully mark as knowledged security patrol.', 'time' => now()->format('Y-m-d H:i:s')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Acknowledged Security Patrol',
                'file' => 'Controller : api/Specific/SecurityDailyController.php',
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
        $user = Auth::user();
        $valid = Validator::make($request->all(), [
            'area' => 'required|exists:areas,id',
            'sheet' => 'required|array|min:1',
            'sheet.*.answer_id' => 'nullable|exists:answers,id',
            'sheet.*.question_id' => 'required|exists:questions,id',
            'sheet.*.type' => 'required|in:Checklist,Text,Upload',
            'sheet.*.required' => 'required|boolean',
            'sheet.*.answer' => Rule::forEach(function ($value, $attribute) use ($request) {
                preg_match('/sheet\.(\d+)\.answer/', $attribute, $matches);
                $item = $request->input("sheet.{$matches[1]}");
                $required = filter_var(
                    $item['required'] ?? false,
                    FILTER_VALIDATE_BOOLEAN
                ) ? 'required' : 'nullable';
                return match ($item['type'] ?? null) {
                    'Checklist' => "$required|in:Normal,Abnormal",
                    'Text' => "$required|string|max:5000",
                    'Upload' => $value instanceof \Illuminate\Http\UploadedFile
                        ? "$required|file|mimes:jpg,jpeg,png,pdf|max:2048"
                        : "$required|in:unchanged,",

                    default => 'nullable',
                };
            }),
        ], [
            'required' => ':attribute is required.',
            'exists' => 'Selected :attribute is invalid.',
            'array' => ':attribute must be an array.',
            'min' => ':attribute must contain at least :min items.',
            'in' => ':attribute has an invalid value.',
            'boolean' => ':attribute must be true or false.',
            'string' => ':attribute must be a string.',
            'max' => ':attribute may not exceed :max characters.',
            'file' => ':attribute must be a valid file.',
            'mimes' => ':attribute must be a file of type: :values.',
            'sheet.*.question_id.required' => 'Question is required.',
            'sheet.*.question_id.exists' => 'Selected question is invalid.',
            'sheet.*.type.required' => 'Question type is required.',
            'sheet.*.type.in' => 'Question type is invalid.',
            'sheet.*.required.required' => 'Question requirement status is required.',
            'sheet.*.required.boolean' => 'Question requirement status must be true or false.',
            'sheet.*.answer.required' => 'This question must be answered.',
            'sheet.*.answer.in' => 'Answer has an invalid value.',
            'sheet.*.answer.string' => 'Answer must be text.',
            'sheet.*.answer.max' => 'Answer may not exceed 5000 characters.',
            'sheet.*.answer.file' => 'Answer must be a valid file.',
            'sheet.*.answer.mimes' => 'File must be JPG, JPEG, PNG, or PDF.',
        ])->validate();
        $anserSheet = AnswerSheet::where('id', '=', $id)->first();
        if (!$anserSheet) {
            return response()->json(['message' => 'Patrol ID not found!'], 404);
        }
        if ($anserSheet->basicinformation->templete->user_id != $user->id) {
            return response()->json(['message' => 'You are not the creator of this patrol report. You are not allowed to edit it.'], 409);
        }
        if ($anserSheet->approved == true) {
            return response()->json(['message' => 'The patrol report has been approved. You are not allowed to edit it.'], 409);
        }
        $last = SheetApproval::where('answer_sheet_id', '=', $anserSheet->id)->latest()->first();
        if ($last?->approve == true) {
            return response()->json(['message' => 'The patrol report has been approved. You are not allowed to edit it.'], 409);
        }
        DB::beginTransaction();
        try {
            $date = now()->format('d-m-Y');
            $patrolArea = $anserSheet->patrolarea()->firstOrCreate(
                ['area_id' => $valid['area']],
                ['check' => true]
            );
            foreach ($valid['sheet'] as $item) {
                // Cari jawaban lama atau buat baru
                $answer = !empty($item['answer_id']) ? Answer::find($item['answer_id']) : new Answer();
                if (!$answer->exists) {
                    $answer->answer_sheet_id = $anserSheet->id;
                    $answer->patrol_area_id = $patrolArea->id;
                    $answer->question_id = $item['question_id'];
                }
                if ($item['type'] === 'Upload') {
                    if ($item['answer'] instanceof \Illuminate\Http\UploadedFile) {
                        // Hapus gambar lama
                        if ($answer->answer_img) {
                            Storage::disk('public')->delete($answer->answer_img);
                        }
                        // Simpan gambar baru
                        $path = $item['answer']->store('patrols/' . $date, 'public');
                        $answer->answer_img = $path;
                    } elseif ($item['answer'] === '') {
                        // Hapus gambar
                        if ($answer->answer_img) {
                            Storage::disk('public')->delete($answer->answer_img);
                        }
                        $answer->answer_img = null;
                    }
                } elseif ($item['type'] === 'Text') {
                    $answer->answer_text = $item['answer'] ?? null;
                } elseif ($item['type'] === 'Checklist') {
                    $answer->answer_checklist = match ($item['answer'] ?? null) {
                        'Normal' => true,
                        'Abnormal' => false,
                        default => null,
                    };
                }
                $answer->save();
            }
            if ($last?->approve == false && $last) {
                $last->update([
                    'approve' => true
                ]);
                $user->log()->create([
                    'log' => 'revising the patrol report for the ' . $patrolArea->area->name . ' which was created on ' . $anserSheet->basicinformation->date->date . ' on ' . $date
                ]);
            }
            $user->log()->create([
                'log' => 'Renew security patrol report for ' . $patrolArea->area->name . ' which was created on ' . $anserSheet->basicinformation->date->date . ' on ' . $date
            ]);
            DB::commit();
            return response()->json(['message' => 'Patrol has been successfully updated.']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Update Security Patrol',
                'file' => 'Controller : api/Specific/SecurityDailyController.php',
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
