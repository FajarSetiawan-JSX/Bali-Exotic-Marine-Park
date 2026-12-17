<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'division_id'])]
class AssignSupervisor extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
    public function sheet(): HasMany
    {
        return $this->hasMany(AnswerSheet::class, 'spv_id');
    }
    public function workorderdone(): HasMany
    {
        return $this->hasMany(WorkOrderResult::class, 'assign_supervisor_id');
    }
    public function acknowledgedreschedule(): HasMany
    {
        return $this->hasMany(RescheduleAcknowledged::class, 'spv_id');
    }
    public function acknowledgedabsence(): HasMany
    {
        return $this->hasMany(AbsenceAcknowledged::class, 'spv_id');
    }
    public function acknowledgedbasicinformation(): HasMany
    {
        return $this->hasMany(BasicInformationAcknowledged::class, 'spv_id');
    }
    public function acknowledgedcbc(): HasMany
    {
        return $this->hasMany(CbcAcknowledged::class, 'spv_id');
    }
    public function acknowledgedchimestry(): HasMany
    {
        return $this->hasMany(ChimestryAcknowledged::class, 'spv_id');
    }
}
