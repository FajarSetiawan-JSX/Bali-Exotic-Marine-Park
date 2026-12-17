<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetPurchaseOrdersResource extends JsonResource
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
            'type' => $this->type,
            'item' => $this?->purchaseitem ? $this->purchaseitem->item->name : $this->item,
            'supplier' => $this->supplier,
            'nominal' => $this->nominal,
            'rekening' => $this->rekening,
            'category' => $this->category,
            'status' => $this->status,
            'duration' => $this->duration,
            'remark' => $this->remark,
            'date' => $this->basic->date->date,
            'officer' => [
                'name' => $this->basic->templete->user->name,
                'division' => $this->basic->templete->user->getdivision(),
                'profile' => $this->basic->templete->user->profile,
                'spv' => $this->spv->name
            ],
            'approve' => $this?->latestApprove ? [
                'id' => $this->latestApprove->id,
                'approved' => $this->latestApprove->approved,
                'revised' => $this->latestApprove->revised,
                'remark' => $this->latestApprove->remark,
                'at' => $this->latestApprove->created_at,
                'arrive' => $this->latestApprove?->arrive ? [
                    'id' => $this->latestApprove->arrive->id,
                    'approved' => $this->latestApprove->arrive->approved,
                    'revised' => $this->latestApprove->arrive->revised,
                    'remark' => $this->latestApprove->arrive->remark,
                    'at' => $this->latestApprove->arrive->created_at,
                ] : null,
            ] : null,
        ];
    }
}
