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
}
