<?php

namespace App\Http\Resources\Specific;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetPoolreportsResource extends JsonResource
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
            'pool' => $this->pool->name,
            'pool_id' => $this->pool->id,
            'time' => Carbon::parse($this->time)->format('H:i'),
            'date' => $this->basic->date->date,
            'ph' => $this->ph,
            'c' => $this->celcius,
            'sanalitas' => $this->sanalitas,
            'chlorine' => $this->chlorine,
            'alkanilitas' => $this->alkalinitas,
            'orp' => $this->orp,
            'remark' => $this->resource->getAttribute('additional'),
            'officer' => [
                'name' => $this->basic->templete->user->name,
                'division' => $this->basic->templete->user->getdivision(),
                'profile' => $this->basic->templete->user->profile,
                'position' => $this->basic->templete->user->getposition()
            ]
        ];
    }
}
