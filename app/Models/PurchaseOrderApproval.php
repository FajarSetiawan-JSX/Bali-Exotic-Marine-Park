<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['purchase_order_id', 'approved', 'revised', 'remark'])]
class PurchaseOrderApproval extends Model
{
    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }
    public function arrive(): HasOne
    {
        return $this->hasOne(Arrive::class, 'purchase_order_approval_id');
    }
}
