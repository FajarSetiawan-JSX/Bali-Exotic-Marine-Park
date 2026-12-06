<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetWorkordersResource extends JsonResource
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
            'status' => $this->status,
            'confirm' => $this->confirm,
            'remark' => $this->remark,
            'img' => $this->img,
            'confirm_at' => $this->confirm_at,
            'in' => $this->basic->date->date,
            'date' => $this->created_at,
            'item' => [
                'id' => $this->item->item->id ?? '',
                'name' => $this->item->item->name ?? '',
                'category' => $this->item->item->category ?? '',
                'qty' => $this->item->quantity ?? '',
                'img' => $this->item->item->img ?? null
            ],
            'officer' => [
                'name' => $this->basic->templete->user->name,
                'profile' => $this->basic->templete->user->profile,
                'division' => $this->basic->templete->user->getdivision() ?? '',
                'position' => $this->basic->templete->user->getposition() ?? '',
            ],
            'supervisor' => [
                'name' => $this->spv->name ?? '',
                'profile' => $this->spv->profile ?? null,
                'division' => $this->spv->getdivision() ?? '',
                'position' => $this->spv->getposition() ?? ''
            ],
            'assign' => $this->item?->assign ? [
                'id' => $this->item->assign->id,
                'status' => $this->item->assign->status,
                'officer' => [
                    'name' => $this->item->assign->userDivisionPosition->user->name,
                    'profile' => $this->item->assign->userDivisionPosition->user->profile,
                    'division' => $this->item->assign->userDivisionPosition->user->getdivision() ?? '',
                    'position' => $this->item->assign->userDivisionPosition->user->getposition() ?? '',
                ],
                'done_at' => $this->item->assign->done_at ?? null,
                'start_at' => $this->item->assign->start_at ?? null,
                'end_at' => $this->item->assign->end_at ?? null,
            ] : null,
            'result' => $this->item?->assign?->result ? [
                'id' => $this->item->assign->result->id,
                'done_at' => $this->item->assign->result->done_at ?? null,
                'note' => $this->item->assign->result->notes,
            ] : null
        ];
    }
}
