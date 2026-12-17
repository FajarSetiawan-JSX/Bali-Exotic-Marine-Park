<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'basic_information_id',
    'mammal_id',
    'blood_check_id',
    'alb',
    'alp',
    'alt',
    'amy',
    'tbil',
    'bun',
    'ca',
    'phos',
    'cre',
    'glu',
    'na_plus',
    'k_plus',
    'tp',
    'glob',
    'hem',
    'lip',
    'ict',
    'note',
    'img',
])]
class Chimestry extends Model
{
    public function basic(): BelongsTo
    {
        return $this->belongsTo(BasicInformation::class, 'basic_information_id');
    }
    public function mammal(): BelongsTo
    {
        return $this->belongsTo(Mamals::class, 'mammal_id');
    }
    public function bloodCheck(): BelongsTo
    {
        return $this->belongsTo(BloodCheck::class, 'blood_check_id');
    }
    public function approval(): HasOne
    {
        return $this->hasOne(ChimestryApproval::class, 'chimestry_id');
    }
}
