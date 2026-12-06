<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\GetContractsResource;
use App\Http\Resources\Specific\GetControlsResource;
use App\Models\Answer;
use App\Models\AnswerSheet;
use App\Models\DivisionPosition;
use App\Models\Question;
use App\Models\SheetApproval;
use App\Models\UserDivisionPosition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ControlController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sheet = AnswerSheet::whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Control');
        })->orderBy('created_at', 'desc')->with(['basicinformation.templete.user']);
        $user = Auth::user();
        if ($user->getlevel() == 3) {
            if ($user->getrole() == 'Head') {
                $divisi = $user->getdivision();
                $sheet = $sheet->whereHas('answer.question.report.division', function ($query) use ($divisi) {
                    $query->where('name', '=', $divisi);
                });
            } else {
                $id = $user->id;
                $sheet = $sheet->whereHas('basicinformation.templete.user', function ($q) use ($id) {
                    $q->where('id', '=', $id);
                });
            }
        }
        if ($user->getlevel() == 2) {
            $id = $user->id;
            $sheet = $sheet->whereHas('basicinformation.templete.divisionworktime.division.assign', function ($q) use ($id) {
                $q->where('user_id', '=', $id);
            });
        }
        if ($request->filled('search')) {
            $author = $request->search;
            $sheet = $sheet->whereHas('basicinformation.templete.user', function ($q) use ($author) {
                $q->where('name', 'like', '%' . $author . '%');
            });
        }
        if ($request->filled('from') && $request->filled('to')) {
            $from = $request->from;
            $to = $request->to;
            $sheet = $sheet->whereHas('basicinformation.date', function ($q) use ($from, $to) {
                $q->whereBetween('date', [$from, $to]);
            });
        }
        if ($request->filled('division')) {
            $divisi = $request->division;
            $sheet = $sheet->whereHas('basicinformation.templete.divisionworktime.division', function ($q) use ($divisi) {
                $q->where('name', '=', $divisi);
            });
        }
        if ($request->filled('status')) {
            $sheet = $sheet->where('approved', '=', $request->status == 'acknowledged' ? TRUE : FALSE);
        }
        return GetControlsResource::collection($sheet->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'basic' => 'required|exists:basic_information,id',
            'sheet' => 'required|array|min:1',
            'sheet.*.question_id' => 'required|exists:questions,id',
            'sheet.*.type' => 'required|in:Checklist,Text,Upload',
            'sheet.*.required' => 'boolean|required',
            'sheet.*.answer' => Rule::forEach(function ($value, $attribute, $data) use ($request) {
                $index = explode('.', $attribute)[1];
                $item = $request->sheet[$index];
                $question = Question::find($item['question_id']);
                $required = filter_var(
                    $item['required'] ?? false,
                    FILTER_VALIDATE_BOOLEAN
                );
                if ($question?->reference_question_id) {
                    $parent = collect($request->sheet)->firstWhere(
                        'question_id',
                        $question->reference_question_id
                    );
                    $required = $required && ($parent['answer'] ?? null) === 'Abnormal';
                }
                $required = $required ? 'required' : 'nullable';
                return match ($item['type'] ?? null) {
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
        DB::beginTransaction();
        try {
            $date = now()->format('d-m-Y');
            $sheet = AnswerSheet::Create([
                'basic_information_id' => $valid['basic'],
            ]);
            foreach ($valid['sheet'] as $item) {
                $answer = Answer::create([
                    'answer_sheet_id' => $sheet->id,
                    'question_id' => $item['question_id'],
                    'answer_checklist' => null,
                    'answer_text' => null,
                    'answer_img' => null,
                ]);
                if ($item['type'] === 'Upload') {
                    if (!empty($item['answer'])) {
                        $path = $item['answer']->store('control/' . $date, 'public');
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
                'log' => 'create new control report at ' . $date
            ]);
            DB::commit();
            return response()->json(['message' => 'Incident created successfully.']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new Control Report',
                'file' => 'Controller : api/Specific/ControlController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function acknowledged($id)
    {
        $sheet = AnswerSheet::findOrfail($id);
        if ($sheet->approved == TRUE) {
            return response()->json(['message' => 'This control report has been read by the supervisor.'], 409);
        }
        $sheet->update([
            'approved' => TRUE
        ]);
        $user = Auth::user();
        $user->log()->create([
            'log' => 'Mark control report as acknowledged at ' . now()
        ]);
        return response()->json(['message' => 'Success mark as knowledged']);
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
        $answers = Answer::whereIn('id', collect($request->sheet)->pluck('id'))->get()->keyBy('id');
        $valid = Validator::make($request->all(), [
            'sheet' => 'required|array|min:1',
            'sheet.*.id' => 'required|exists:answers,id',
            'sheet.*.question_id' => 'required|exists:questions,id',
            'sheet.*.type' => 'required|in:Checklist,Text,Upload',
            'sheet.*.required' => 'boolean|required',
            'sheet.*.remove_file' => 'boolean',
            'sheet.*.answer' => Rule::forEach(function ($value, $attribute, $data) use ($request, $answers) {
                $index = explode('.', $attribute)[1];
                $item = $request->sheet[$index];
                $question = Question::find($item['question_id']);
                $required = filter_var($item['required'] ?? false, FILTER_VALIDATE_BOOLEAN);
                if ($question?->reference_question_id) {
                    $parent = collect($request->sheet)->firstWhere('question_id', $question->reference_question_id);
                    $required = $required && ($parent['answer'] ?? null) === 'Abnormal';
                }
                if (($item['type'] ?? null) === 'Upload') {
                    // file lama masih dipakai kalau tidak ditandai hapus
                    $hasOld = $answers[$item['id'] ?? null]?->answer_img
                        && !filter_var($item['remove_file'] ?? false, FILTER_VALIDATE_BOOLEAN);
                    $required = ($required && !$hasOld) ? 'required' : 'nullable';
                    return "$required|file|mimes:jpg,jpeg,png,pdf|max:2048";
                }
                $required = $required ? 'required' : 'nullable';
                return match ($item['type'] ?? null) {
                    'Checklist' => "$required|in:Normal,Abnormal",
                    'Text' => "$required|string|max:5000",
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
        $sheet = AnswerSheet::where('id', '=', $id)->with(['answer.question'])->first();
        if (!$sheet) {
            return response()->json(['message' => 'Control report ID not found!'], 404);
        }
        $last = SheetApproval::where('answer_sheet_id', '=', $sheet->id)->latest()->first();
        if ($last?->approve == true || $sheet->approved == true) {
            return response()->json(['message' => 'The control report has been approved. You are not allowed to edit it.'], 409);
        }
        DB::beginTransaction();
        try {
            $date = now()->format('d-m-Y');
            foreach ($valid['sheet'] as $item) {
                $answer = Answer::where('id', $item['id'])->where('answer_sheet_id', $sheet->id)->firstOrFail();
                if ($item['type'] === 'Upload') {
                    if (!empty($item['answer'])) {
                        if ($answer->answer_img) Storage::disk('public')->delete($answer->answer_img);
                        $answer->update(['answer_img' => $item['answer']->store('incident/' . $date, 'public')]);
                    } elseif (!empty($item['remove_file'])) {
                        if ($answer->answer_img) Storage::disk('public')->delete($answer->answer_img);
                        $answer->update(['answer_img' => null]);
                    }
                } elseif ($item['type'] === 'Checklist') {
                    $answer->update(['answer_checklist' => match ($item['answer'] ?? null) {
                        'Normal' => true,
                        'Abnormal' => false,
                        default => null,
                    }]);
                } else {
                    $answer->update(['answer_text' => $item['answer'] ?? null]);
                }
            }
            $user = Auth::user();
            $user->log()->create([
                'log' => 'Update control report at ' . $date
            ]);
            DB::commit();
            return response()->json(['message' => 'Control report successfuly updated']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Update Control Report',
                'file' => 'Controller : api/Specific/IncidnetController.php',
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

    public function approve(Request $request, $id)
    {
        $valid = Validator::make($request->all(), [
            'aproval' => 'required|boolean'
        ], [
            'required' => 'Input is required',
            'boolean' => 'Invalid value'
        ])->validate();
        $sheet = AnswerSheet::where('id', '=', $id)->first();
        if (!$sheet) {
            return response()->json(['message' => 'Opening Gear Check report ID not found!'], 404);
        }
        $user = Auth::user();
        $divisionposition = DivisionPosition::where('name', '=', $user->getposition())->first();
        $userdivisionposition = UserDivisionPosition::where('user_id', '=', $user->id)->where('division_position_id', '=', $divisionposition->id)->latest()->first();
        if (!$userdivisionposition) {
            return response()->json(['message' => 'You are not registered for any position!'], 404);
        }
        $sheet->approval()->create([
            'user_division_position_id' => $userdivisionposition->id,
            'approve' => $valid['aproval']
        ]);
        $user->log()->create([
            'log' => $valid['aproval'] ? 'Approve' : 'Reject' . ' ' . $sheet->basicinformation->templete->user->name . ' Control report at ' . now()->format('d-m-Y')
        ]);
        return response()->json(['message' => $valid['aproval'] ? 'Approve' : 'Reject' . ' Control report successfully.']);
    }
}
