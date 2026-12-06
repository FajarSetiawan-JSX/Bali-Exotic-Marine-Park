<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
#[Fillable(['work_order_item_assign_id', 'assign_supervisor_id', 'notes', 'done_at'])]
class WorkOrderResult extends Model
{
    public function workOrderItemAssign(): BelongsTo
    {
        return $this->belongsTo(WorkOrderItemAssign::class, 'work_order_item_assign_id');
    }
    public function assignSupervisor(): BelongsTo
    {
        return $this->belongsTo(AssignSupervisor::class, 'assign_supervisor_id');
    }
}
