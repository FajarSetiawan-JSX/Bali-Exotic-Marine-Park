<?php

namespace App\Http\Resources\Specific;

use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetPatrolsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shift' => $this->basicinformation->templete->name,
            'date' => $this->basicinformation->date->date,
            'officer' => $this->basicinformation->templete->user->name,
            'user_id' => $this->basicinformation->templete->user->id,
            'checked_total' => $this->patrolarea()->count(),
            'case' => Answer::whereHas('answersheet', function ($q) {
                $q->where('id', $this->id);
            })->whereHas('question', function ($q) {
                $q->where('case', 'Case');
            })->where(function ($q) {
                $q->whereNotNull('answer_checklist')
                    ->orWhereNotNull('answer_text')
                    ->orWhereNotNull('answer_img');
            })->count(),
            'acknowledged' => $this->approved,
            'approval' => $this->approval()->latest('created_at')->first() ?? null,
            'at' => $this->updated_at
        ];
    }
}
