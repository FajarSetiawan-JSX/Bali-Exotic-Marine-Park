<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['basic_information_approval_id', 'spv_id', 'acknowledged'])]
class BasicInformationAcknowledged extends Model
{
    public function approve(): BelongsTo
    {
        return $this->belongsTo(BasicInformationApproval::class, 'basic_information_approval_id');
    }
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(AssignSupervisor::class, 'spv_id');
    }
}
