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
    'rbc',
    'hct',
    'hgb',
    'mcv',
    'mch',
    'mchc',
    'rdw',
    'retic_percent',
    'retic',
    'wbc',
    'neu_percent',
    'lym_percent',
    'mono_percent',
    'eos_percent',
    'baso_percent',
    'neu',
    'lym',
    'mono',
    'eos',
    'baso',
    'plt',
    'mpv',
    'pdw',
    'pct',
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
class Cbc extends Model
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
        return $this->hasOne(CbcApproval::class, 'cbc_id');
    }
}
