<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['basic_information_id', 'spv_id', 'supplier', 'type', 'item', 'nominal', 'rekening', 'category', 'status', 'duration', 'remark'])]
class PurchaseOrder extends Model
{
    public function basic(): BelongsTo
    {
        return $this->belongsTo(BasicInformation::class, 'basic_information_id');
    }
    public function spv(): BelongsTo
    {
        return $this->belongsTo(User::class, 'spv_id');
    }
    public function purchaseitem(): HasOne
    {
        return $this->hasOne(PurchaseOrderItem::class, 'purchase_order_id');
    }
    public function approve(): HasMany
    {
        return $this->hasMany(PurchaseOrderApproval::class, 'purchase_order_id');
    }
    public function latestApprove(): HasOne
    {
        return $this->hasOne(PurchaseOrderApproval::class)->latestOfMany();
    }
}
