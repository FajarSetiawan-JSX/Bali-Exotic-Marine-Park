<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['division_id', 'name', 'slug', 'category', 'maintenance', 'damaged', 'total', 'img'])]
class Item extends Model
{
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
    public function workOrder(): HasMany
    {
        return $this->hasMany(WorkOrderItem::class, 'item_id');
    }
    public function purchaseOrder(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class, 'item_id');
    }
}
