<?php

namespace App\Http\Resources\Specific;

use App\Models\Question;
use App\Models\SheetApproval;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetIncidentsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $questions = Question::where('case', '=', 'Incident')->whereHas('report.division', function ($q) {
            $q->where('name', '=', $this->basicinformation->templete->user->getdivision());
        })->whereHas('report.report', function($query){
            $query->where('name', '=', 'Incident');
        })->with(['answer' => function ($q) {
            $q->whereHas('answersheet', function ($query) {
                $query->where('id', '=', $this->id);
            });
        }])->get();
        $last = SheetApproval::where('answer_sheet_id', '=', $this->id)->latest()->first();
        return [
            'id' => $this->id,
            'author' => [
                'name' => $this->basicinformation->templete->user->name,
                'division' => $this->basicinformation->templete->user->getdivision() ?? '',
                'position' => $this->basicinformation->templete->user->getposition() ?? '',
            ],
            'date' => $this->basicinformation->date->date,
            'acknowledged' => $this->approved,
            'approve' => $last ? $last->approved : null,
            'on' => $this->updated_at,
            'approve_at' => $last ? $last->create_at : null,
            'questions' => $questions->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => $item->type,
                    'case' => $item->case,
                    'question' => $item->question,
                    'answer' => $item->answer->map(function ($answer) use ($item) {
                        return match ($item->type) {
                            'Checklist' => $answer->answer_checklist,
                            'Text' => $answer->answer_text,
                            'Upload' => $answer->answer_img,
                            default => null
                        };
                    })->first()
                ];
            })
        ];
    }
}
