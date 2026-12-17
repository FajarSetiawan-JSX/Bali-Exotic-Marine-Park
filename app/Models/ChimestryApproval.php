<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['chimestry_id', 'user_division_position_id', 'approve'])]
class ChimestryApproval extends Model
{
    public function chimestry(): BelongsTo
    {
        return $this->belongsTo(Chimestry::class, 'chimestry_id');
    }
    public function userdivisionposition(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
    public function acknowledged(): HasOne
    {
        return $this->hasOne(ChimestryAcknowledged::class, 'chimestry_approval_id');
    }
}
