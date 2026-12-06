<?php

namespace App\Http\Resources\Specific;

use App\Models\SheetApproval;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetClosingsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $last = SheetApproval::where('answer_sheet_id', '=', $this->id)->latest()->first();
        return [
            'id' => $this->id,
            'author' => [
                'name' => $this->basicinformation->templete->user->name,
                'division' => $this->basicinformation->templete->user->getdivision() ?? '',
                'position' => $this->basicinformation->templete->user->getposition() ?? '',
                'shift' => $this->basicinformation->templete->name
            ],
            'date' => $this->basicinformation->date->date,
            'acknowledged' => $this->approved,
            'approve' => $last ? $last->approve : false,
            'on' => $this->updated_at,
            'approve_at' => $last ? $last->create_at : null,
            'revised' => $last ? $last->revised : false,
            'revised_at' => $last ? $last->updated_at : null,
            'questions' => $this->answer->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => $item->question->type,
                    'case' => $item->question->case,
                    'question' => $item->question->question,
                    'reference' => $item->question->reference_question_id,
                    'answer' => match (true) {
                        !is_null($item->answer_checklist) => $item->answer_checklist,
                        !is_null($item->answer_text) => $item->answer_text,
                        !is_null($item->answer_img) => $item->answer_img,
                        default => null
                    }
                ];
            })
        ];
    }
}
