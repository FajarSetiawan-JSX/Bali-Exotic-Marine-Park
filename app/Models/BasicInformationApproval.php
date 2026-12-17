<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['basic_information_id', 'user_division_position_id', 'approved'])]
class BasicInformationApproval extends Model
{
    public function basicInformation(): BelongsTo
    {
        return $this->belongsTo(BasicInformation::class, 'basic_information_id');
    }
    public function approve(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
    public function acknowledged(): HasOne
    {
        return $this->hasOne(BasicInformationAcknowledged::class, 'basic_information_approval_id');
    }
}
