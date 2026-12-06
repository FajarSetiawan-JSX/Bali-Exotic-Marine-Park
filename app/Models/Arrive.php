<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['basic_information_id', 'purchase_order_approval_id', 'supplier', 'item', 'nominal', 'pcs', 'remark', 'img', 'approve', 'approve_at'])]
class Arrive extends Model
{
    public function basic(): BelongsTo
    {
        return $this->belongsTo(BasicInformation::class, 'basic_information_id');
    }
    public function purchaseOrderApproval(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrderApproval::class, 'purchase_order_approval_id');
    }
}
