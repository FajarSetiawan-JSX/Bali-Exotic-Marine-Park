<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['booking_id', 'program_category_id', 'session'])]
class BookingOrder extends Model
{
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
    public function program(): BelongsTo
    {
        return $this->belongsTo(ProgramCategory::class, 'program_category_id');
    }
    public function assignawf(): HasOne
    {
        return $this->hasOne(BookingAssignAWF::class, 'booking_order_id');
    }
}
