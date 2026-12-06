<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetPurchaseOrderResource extends JsonResource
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
            'item' => $this->item,
            'supplier' => $this->supplier,
            'nominal' => $this->nominal,
            'rekening' => $this->rekening,
            'category' => $this->category,
            'status' => $this->status,
            'duration' => $this->duration,
            'remark' => $this->remark,
            'confirm' => $this->confirm,
            'confirm_at' => $this->confirm_at,
            'date' => $this->basic->date->date,
            'officer' => [
                'name' => $this->basic->templete->user->name,
                'division' => $this->basic->templete->user->getdivision(),
                'profile' => $this->basic->templete->user->profile,
                'spv' => $this->spv->name
            ],
            'arrive' => $this->arrive ? [
                'id' => $this->arrive->id,
                'supplier' => $this->arrive->supplier,
                'item' => $this->arrive->item,
                'nominal' => $this->arrive->nominal,
                'pcs' => $this->arrive->pcs,
                'remark' => $this->arrive->remark,
                'img' => $this->arrive->img,
                'date' => $this->arrive->basic->date->date
            ] : null
        ];
    }
}
