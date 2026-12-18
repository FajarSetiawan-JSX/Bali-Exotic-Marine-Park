<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['date_id', 'templete_id'])]
class Schedule extends Model
{
    public function date(): BelongsTo
    {
        return $this->belongsTo(Date::class, 'date_id');
    }
    public function templete(): BelongsTo
    {
        return $this->belongsTo(Templete::class, 'templete_id');
    }
    public function absen(): HasOne
    {
        return $this->hasOne(Absen::class, 'schedule_id');
    }
    public function reschedulefrom(): HasMany
    {
        return $this->hasMany(Reschedule::class, 'from_schedule_id');
    }
    public function rescheduleto(): HasMany
    {
        return $this->hasMany(Reschedule::class, 'to_schedule_id');
    }
    public function presence(): HasOne
    {
        return $this->hasOne(Presences::class, 'schedule_id');
    }

    public function effectiveTemplete(): ?Templete
    {
        $requesterRole = $this->templete?->user?->getrole();
        $approvedFrom = $this->reschedulefrom->sortByDesc('created_at')->first(
            fn (Reschedule $reschedule) => $this->isRescheduleReady($reschedule, $requesterRole)
        );
        $approvedTo = $this->rescheduleto->sortByDesc('created_at')->first(
            fn (Reschedule $reschedule) => $this->isRescheduleReady(
                $reschedule,
                $reschedule->from?->templete?->user?->getrole()
            )
        );

        return $approvedFrom?->to?->templete
            ?? $approvedTo?->from?->templete
            ?? $this->templete;
    }

    private function isRescheduleReady(Reschedule $reschedule, ?string $requesterRole): bool
    {
        if ($reschedule->approve?->approve !== 'approved') {
            return false;
        }

        return $requesterRole !== 'Head'
            || (bool) $reschedule->approve?->acknowledged?->acknowledged;
    }
}
