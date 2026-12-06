<?php

namespace App\Http\Resources\Specific;

use App\Models\UserDivisionPosition;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetMaintenanceResource extends JsonResource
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
            'work_order_item_id' => $this->work_order_item_id,
            'user_division_position_id' => $this->user_division_position_id,
            'status' => $this->status,
            'done_at' => $this->done_at,
            'start_at' => $this->start_at,
            'end_at' => $this->end_at,
            'date' => $this->created_at,
            'item' => [
                'id' => $this->workOrderItem->item->id,
                'name' => $this->workOrderItem->item->name,
                'category' => $this->workOrderItem->item->category
            ],
            'workorder' => [
                'id' => $this->workOrderItem->workorder?->id ?? null,
                'division' => $this->workOrderItem->workorder->basic->templete->user->getdivision() ?? null,
                'position' => $this->workOrderItem->workorder->basic->templete->user->getposition() ?? null,
                'quantity' => $this->workOrderItem->quantity,
                'status' => $this->workOrderItem->workorder?->status ?? null,
                'confirm' => $this->workOrderItem->workorder?->confirm ?? null,
                'confirm_at' => $this->workOrderItem->workorder?->confirm_at ?? null,
                'remark' => $this->workOrderItem->workorder?->remark ?? null,
                'img' => $this->workOrderItem->workorder?->img ?? null,
            ]
        ];
    }
}
