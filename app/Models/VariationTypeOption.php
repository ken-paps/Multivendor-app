<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VariationTypeOption extends Model
{
    public $timestamps = false;

    protected $casts = ['images' => 'array'];

    public function variation_type(): BelongsTo
    {
        return $this->belongsTo(VariationType::class);
    }
}
