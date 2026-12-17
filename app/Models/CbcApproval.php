<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['cbc_id', 'user_division_position_id', 'approve'])]
class CbcApproval extends Model
{
    public function cbc(): BelongsTo
    {
        return $this->belongsTo(Cbc::class, 'cbc_id');
    }
    public function userdivisionposition(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
    public function acknowledged(): HasOne
    {
        return $this->hasOne(CbcAcknowledged::class, 'cbc_approve_id');
    }
}
