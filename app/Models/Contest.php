<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'judge_count',
        'contestant_count',
        'tabulator_name',
        'logo',
        'pageant_logo',
        'active',
        'completed',
    ];

    protected $casts = [
        'judge_count' => 'integer',
        'contestant_count' => 'integer',
        'active' => 'boolean',
        'completed' => 'boolean',
    ];

    public function exposures(): HasMany
    {
        return $this->hasMany(Exposure::class)->orderBy('order');
    }

    public function contestants(): HasMany
    {
        return $this->hasMany(Contestant::class)->orderBy('number');
    }

    public function judges(): HasMany
    {
        return $this->hasMany(Judge::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'double' => 'Double Contest',
            'group' => 'Group Contest',
            default => 'Single Contest',
        };
    }

    public function overallResults()
    {
        $results = $this->contestants->map(function (Contestant $contestant) {
            $total = $this->exposures->sum(fn (Exposure $exposure) => $exposure->totalForContestant($contestant));

            return [
                'contestant' => $contestant,
                'total' => round($total, 2),
            ];
        });

        return $results->sortByDesc('total')->values()->map(function ($item, $index) {
            $item['rank'] = $index + 1;
            return (object) $item;
        });
    }
}
