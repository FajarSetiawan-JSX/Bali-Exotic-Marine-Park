<?php

namespace App\Http\Controllers\api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\GetQuestionResource;
use App\Http\Resources\Admin\GetQuestionsResource;
use App\Models\Division;
use App\Models\DivisionReport;
use App\Models\Question;
use App\Models\Section;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $questions = Question::with(['report.division', 'report.report', 'area'])->orderBy('created_at', 'desc');
        if ($request->filled('division')) {
            $d = $request->division;
            $questions = $questions->whereHas('report.division', function ($q) use ($d) {
                $q->where('id', '=', $d);
            });
        }
        if ($request->filled('report')) {
            $r = $request->report;
            $questions = $questions->whereHas('report.report', function ($q) use ($r) {
                $q->where('id', '=', $r);
            });
        }
        $questions = $questions->paginate(15)->withQueryString();
        return GetQuestionsResource::collection($questions);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'division' => 'required|exists:divisions,name|string',
            'report' => 'required|exists:reports,name|string',
            'area' => 'nullable|exclude_unless:division,Security|required_if:report,Patrol|exists:areas,id',
            'typeAnswer' => 'required|in:Checklist,Text,Upload',
            'typeQuestion' => 'required|in:Normal,Incident,Additional,Case',
            'required' => 'required|boolean',
            'question' => 'required|string',
            'caseTypeAnswer' => 'nullable|string|in:Text,Upload',
            'caseQuestion' => 'nullable|string|required_with:caseTypeAnswer'
        ], [
            'required' => ':attribute is required.',
            'required_if' => ':attribute is required when division is Security and report is Patrol.',
            'string' => ':attribute must be a string.',
            'in' => 'The selected :attribute is invalid.',
            'exists' => ':attribute does not exist.',
        ])->validate();
        $division = $valid['division'];
        $report = $valid['report'];
        $divisionreport = DivisionReport::whereHas('division', function ($q) use ($division) {
            $q->where('name', '=', $division);
        })->whereHas('report', function ($query) use ($report) {
            $query->where('name', '=', $report);
        })->first();
        if (!$divisionreport) {
            return response()->json(['message' => 'The division you selected has no ' . $report . ' reports.'], 404);
        }
        DB::beginTransaction();
        try {
            $question = Question::create([
                'division_report_id' => $divisionreport->id,
                'area_id' => $report == 'Patrol' ? $valid['area'] : null,
                'case' => $valid['typeQuestion'],
                'type' => $valid['typeAnswer'],
                'required_answer' => $valid['required'],
                'question' => $valid['question'],
            ]);
            if ($valid['caseTypeAnswer'] && $valid['caseQuestion']) {
                Question::create([
                    'reference_question_id' => $question->id,
                    'division_report_id' => $divisionreport->id,
                    'area_id' => $report == 'Patrol' ? $valid['area'] : null,
                    'case' => 'Case',
                    'type' => $valid['caseTypeAnswer'],
                    'required_answer' => TRUE,
                    'question' => $valid['caseQuestion'],
                ]);
            }
            $question->load('report.division', 'report.report', 'area');
            DB::commit();
            return new GetQuestionResource($question);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'create new question',
                'file' => 'Controller : api/SuperAdmin/QuestionController.php',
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
            'division' => 'required|exists:divisions,name',
            'report' => 'required|exists:reports,name',
            'area' => 'nullable|exclude_unless:division,Security|required_if:report,Patrol|exists:areas,id',
            'typeAnswer' => 'required|in:Checklist,Text,Upload',
            'typeQuestion' => 'required|in:Normal,Incident,Additional,Case',
            'required' => 'required|boolean',
            'question' => 'required|string',
        ], [
            'required' => ':attribute is required.',
            'required_if' => ':attribute is required when division is Security and report is Patrol.',
            'string' => ':attribute must be a string.',
            'in' => 'The selected :attribute is invalid.',
            'exists' => ':attribute does not exist.',
        ])->validate();
        $division = $valid['division'];
        $report = $valid['report'];
        $divisionreport = DivisionReport::whereHas('division', function ($q) use ($division) {
            $q->where('name', '=', $division);
        })->whereHas('report', function ($query) use ($report) {
            $query->where('name', '=', $report);
        })->first();
        if (!$divisionreport) {
            return response()->json(['message' => 'The division you selected has no ' . $report . ' reports.'], 404);
        }
        $question = Question::where('id', '=', $id)->first();
        if (!$question) {
            return response()->json(['message' => 'Question ID not found'], 404);
        }
        DB::beginTransaction();
        try {
            $question->update([
                'division_report_id' => $divisionreport->id,
                'area_id' => $report == 'Patrol' ? $valid['area'] : null,
                'case' => $valid['typeQuestion'],
                'type' => $valid['typeAnswer'],
                'required_answer' => $valid['required'],
                'question' => $valid['question'],
            ]);
            $question->load('report.division', 'report.report', 'area');
            DB::commit();
            return response()->json(['data' => 'Success update question']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Update question',
                'file' => 'Controller : api/SuperAdmin/QuestionController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $question = Question::where('id', '=', $id)->first();
        if (!$question) {
            return response()->json(['message' => 'Question ID not found'], 404);
        }
        $question->delete();
        return response()->json(['data' => 'Success delete question']);
    }
}
