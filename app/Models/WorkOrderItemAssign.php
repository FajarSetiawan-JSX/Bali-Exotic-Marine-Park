<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['work_order_item_id', 'user_division_position_id', 'status', 'done_at', 'start_at', 'end_at'])]
class WorkOrderItemAssign extends Model
{
    public function workOrderItem(): BelongsTo
    {
        return $this->belongsTo(WorkOrderItem::class, 'work_order_item_id');
    }
    public function userDivisionPosition(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
    public function result(): HasOne
    {
        return $this->hasOne(WorkOrderResult::class, 'work_order_item_assign_id');
    }
}
