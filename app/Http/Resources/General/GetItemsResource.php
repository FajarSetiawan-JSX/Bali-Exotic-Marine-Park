<?php

namespace App\Http\Resources\General;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetItemsResource extends JsonResource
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
            'division' => $this->division->name,
            'division_id' => $this->division->id,
            'category' => $this->category,
            'name' => $this->name,
            'normal' => $this->total - $this->maintenance - $this->damaged,
            'maintenance' => $this->maintenance,
            'damaged' => $this->damaged,
            'total' => $this->total,
            'img' => $this->img,
            'date' => $this->created_at
        ];
    }
}
