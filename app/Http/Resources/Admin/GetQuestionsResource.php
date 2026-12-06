<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetQuestionsResource extends JsonResource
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
            'question' => $this->question,
            'type' => $this->type,
            'case' => $this->case,
            'required' => $this->required_answer,
            'division' => $this->report->division->name,
            'division_id' => $this->report->division->id,
            'report' => $this->report->report->name,
            'area' => $this->area?->name ?? null,
            'area_id' => $this->area?->id ?? null,
            'reference' => $this->reference_question_id ?? null
        ];
    }
}
