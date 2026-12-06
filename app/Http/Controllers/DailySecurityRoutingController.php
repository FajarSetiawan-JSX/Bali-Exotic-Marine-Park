<?php

namespace App\Http\Controllers;

use App\Models\AnswerSheet;
use App\Models\Area;
use App\Models\BasicInformation;
use App\Models\Delivery;
use App\Models\DivisionReport;
use App\Models\PatrolArea;
use App\Models\PatrolSection;
use App\Models\Question;
use App\Models\Section;
use App\Models\SheetApproval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use phpDocumentor\Reflection\PseudoTypes\True_;

class DailySecurityRoutingController extends Controller
{
    public function patrols()
    {
        $user = Auth::user();
        $areas = Area::count();
        $patrols = AnswerSheet::whereHas('basicinformation.date', function ($q) {
            $q->where('date', '=', now()->format('Y-m-d'));
        })->whereHas('patrolarea')->with(['patrolarea.answer.question']);
        if ($user->getlevel() == 3) {
            $patrols = $patrols->whereHas('basicinformation.templete.user', function ($q) use ($user) {
                $q->where('id', '=', $user->id);
            });
        }
        return Inertia::render('Specific/Security/Patrol', ['patrols' => $patrols->get(), 'area' => $areas]);
    }

    public function patrol($basic)
    {
        $basic = BasicInformation::where('id', '=', $basic)->with(['date', 'templete'])->first();
        if (!$basic) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'Basic Information not found!']);
        }
        if ($basic->templete->name != 'Shift 3' && $basic->date->date != now()->format('Y-m-d')) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'Create Basic Information first!']);
        }
        $divisionreport = DivisionReport::whereHas('report', function ($query) {
            $query->where('name', '=', 'Patrol');
        })->whereHas('division', function ($q) {
            $q->where('name', '=', 'Security');
        })->first();
        if (!$divisionreport) {
            return abort(404, 'Security has no patrol report yet!');
        }
        //$sheet = AnswerSheet::where('basic_information_id', '=', $basic->id)->first();
        $areas = Area::with('question.child', 'patrol')->get()->map(function ($area) use ($basic) {
            return [
                'id' => $area->id,
                'name' => $area->name,
                'done' => $area->patrol->first(fn($q) => $q->area_id === $area->id && $q->answersheet?->basic_information_id == $basic->id)?->check ?? false,
                'questions' => $area->question->filter(fn($q) => $q->reference_question_id === null)->map(function ($q) {
                    return [
                        'id' => $q->id,
                        'question' => $q->question,
                        'type' => $q->type,
                        'case' => $q->case,
                        'required_answer' => $q->required_answer,
                        'child' => $q->child ? [
                            'id' => $q->child->id,
                            'question' => $q->child->question,
                            'type' => $q->child->type,
                            'case' => $q->child->case,
                            'required_answer' => $q->child->required_answer,
                        ] : null,
                    ];
                })->values()
            ];
        });
        return Inertia::render('Specific/Security/PatrolCreate', ['areas' => $areas, 'basic' => $basic]);
    }

    public function deliveries()
    {
        $total = Delivery::count();
        $received = Delivery::where('status', '=', true)->count();
        $unreceived = Delivery::where('status', '=', false)->count();
        return Inertia::render('Specific/Security/Delivery', ['total' => $total, 'received' => $received, 'unreceived' => $unreceived]);
    }

    public function patrolpreview($id)
    {
        $answerSheet = AnswerSheet::where('id', '=', $id)->with('patrolarea.answer.question', 'basicinformation.templete.user')->first();
        if (!$answerSheet) {
            return abort(404, 'Patrol report not found!');
        }
        $result = [
            'id' => $answerSheet->id,
            'officer' => [
                'name' => $answerSheet->basicinformation->templete->user->name,
                'position' => $answerSheet->basicinformation->templete->user->getposition(),
                'shift' => $answerSheet->basicinformation->templete->name,
                'start' => $answerSheet->basicinformation->templete->templetetime->time->start,
                'end' => $answerSheet->basicinformation->templete->templetetime->time->end
            ],
            'acknowledged' => $answerSheet->approved,
            'acknowledged_at' => $answerSheet->updated_at,
            'start' => $answerSheet->created_at,
            'areas' => $answerSheet->patrolarea->map(function ($area) {
                return [
                    'id' => $area->id,
                    'area_id' => $area->area_id,
                    'status' => $area->check,
                    'answers' => $area->answer->map(function ($a) {
                        return [
                            'id' => $a->id,
                            'question_id' => $a->question_id,
                            'answer' => $a->answer_checklist !== null ? $a->answer_checklist : ($a->answer_text ?? $a->answer_img),
                            'date' => $a->created_at,
                            'question' => $a->question->question,
                            'reference' => $a->question->reference_question_id ?? null,
                            'type' => $a->question->type,
                            'case' => $a->question->case,
                            'required' => $a->question->required_answer
                        ];
                    })
                ];
            })
        ];
        $areas = Area::with('question')->get();
        return Inertia::render('Specific/Security/PatrolPreview', ['result' => $result, 'areas' => $areas]);
    }

    public function edit($id)
    {
        $sheet = AnswerSheet::where('id', '=', $id)->with(['patrolarea.answer.question'])->first();
        if (!$sheet) {
            return abort(404, 'Patrol ID not found!');
        }
        $last = SheetApproval::where('answer_sheet_id', '=', $sheet->id)->latest()->first();
        if ($last?->approve == true || $sheet->approved == true) {
            return abort(409, 'The patrol report has been approved. You are not allowed to edit it.');
        }
        $result = [
            'id' => $sheet->id,
            'areas' => $sheet->patrolarea->map(function ($area) {
                return [
                    'id' => $area->id,
                    'area_id' => $area->area_id,
                    'status' => $area->check,
                    'answers' => $area->answer->map(function ($a) {
                        return [
                            'id' => $a->id,
                            'question_id' => $a->question_id,
                            'answer' => $a->answer_checklist !== null ? $a->answer_checklist : ($a->answer_text ?? $a->answer_img),
                            'date' => $a->created_at,
                            'question' => $a->question->question,
                            'reference' => $a->question->reference_question_id ?? null,
                            'type' => $a->question->type,
                            'case' => $a->question->case,
                            'required' => $a->question->required_answer
                        ];
                    })
                ];
            })
        ];
        $areas = Area::with('question.child', 'patrol')->get()->map(function ($area) {
            return [
                'id' => $area->id,
                'name' => $area->name,
                'questions' => $area->question->filter(fn($q) => $q->reference_question_id === null)->map(function ($q) {
                    return [
                        'id' => $q->id,
                        'question' => $q->question,
                        'type' => $q->type,
                        'case' => $q->case,
                        'required_answer' => $q->required_answer,
                        'child' => $q->child ? [
                            'id' => $q->child->id,
                            'question' => $q->child->question,
                            'type' => $q->child->type,
                            'case' => $q->child->case,
                            'required_answer' => $q->child->required_answer,
                        ] : null,
                    ];
                })->values()
            ];
        });
        return Inertia::render('Specific/Security/PatrolEdit', ['result' => $result, 'areas' => $areas]);
    }
}
