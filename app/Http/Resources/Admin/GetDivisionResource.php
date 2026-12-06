<?php

namespace App\Http\Resources\Admin;

use App\Models\WorkTime;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetDivisionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $total = $this->getuser()->count();
        $woktime = WorkTime::whereHas('division', function($q){
            $q->where('division_id', '=', $this->id)->where('active', '=', TRUE);
        })->first();
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'level' => $this->level->level,
            'level_id' => $this->level->id,
            'unit' => $this->unit->unit->name,
            'unit_id' => $this->unit->unit->id,
            'work_time_id' => $woktime->id,
            'description' => $this->description,
            'user' => $total > 5 ? $this->getuser()->take(4) : $this->getuser(),
            'total' => $total
        ];
    }
}
