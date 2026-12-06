<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['basic_information_id', 'mamal_id', 'gelatin', 'selar', 'layang'])]
class DietPlan extends Model
{
    public function basic(): BelongsTo
    {
        return $this->belongsTo(BasicInformation::class, 'basic_information_id');
    }
    public function mamal(): BelongsTo
    {
        return $this->belongsTo(Mamals::class, 'mamal_id');
    }
    public function approve(): HasMany
    {
        return $this->hasMany(DietPlanApprove::class, 'diet_plan_id');
    }
}
