<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contestant extends Model
{
    use HasFactory;

    protected $fillable = [
        'contest_id',
        'number',
        'name',
        'second_name',
        'team_name',
        'gender',
    ];

    protected $casts = [
        'number' => 'integer',
    ];

    public function contest(): BelongsTo
    {
        return $this->belongsTo(Contest::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->contest && $this->contest->type === 'double' && $this->gender) {
            return sprintf('%s (%s)', $this->name, ucfirst($this->gender));
        }

        return $this->name;
    }
}
