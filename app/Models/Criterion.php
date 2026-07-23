<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Criterion extends Model
{
    use HasFactory;

    protected $fillable = [
        'exposure_id',
        'name',
        'percentage',
        'min_score',
        'max_score',
        'order',
    ];

    protected $casts = [
        'percentage' => 'integer',
        'min_score' => 'float',
        'max_score' => 'float',
        'order' => 'integer',
    ];

    public function exposure(): BelongsTo
    {
        return $this->belongsTo(Exposure::class);
    }
}
