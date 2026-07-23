<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exposure extends Model
{
    use HasFactory;

    protected $fillable = [
        'contest_id',
        'name',
        'order',
        'is_final',
        'carry_over_percentage',
        'top_n_qualifiers',
        'locked',
    ];

    protected $casts = [
        'order' => 'integer',
        'is_final' => 'boolean',
        'carry_over_percentage' => 'integer',
        'top_n_qualifiers' => 'integer',
        'locked' => 'boolean',
    ];

    public function contest(): BelongsTo
    {
        return $this->belongsTo(Contest::class);
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(Criterion::class)->orderBy('order');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    public function totalForContestant(Contestant $contestant): float
    {
        if ($this->criteria()->exists()) {
            $total = 0;

            foreach ($this->criteria as $criterion) {
                $average = (float) $this->scores()
                    ->where('contestant_id', $contestant->id)
                    ->where('criterion_id', $criterion->id)
                    ->avg('value');

                $total += $average * ($criterion->percentage / 100);
            }

            $rawTotal = round($total, 2);
        } else {
            $rawTotal = round((float) $this->scores()
                ->where('contestant_id', $contestant->id)
                ->whereNull('criterion_id')
                ->avg('value'), 2);
        }

        if (! $this->is_final || $this->carry_over_percentage <= 0) {
            return $rawTotal;
        }

        return round($rawTotal + $this->carryOverForContestant($contestant), 2);
    }

    public function carryOverForContestant(Contestant $contestant): float
    {
        $priorExposures = $this->contest->exposures()
            ->where('order', '<', $this->order)
            ->get();

        if ($priorExposures->isEmpty()) {
            return 0.0;
        }

        $previousTotal = $priorExposures->sum(fn (Exposure $exposure) => $exposure->totalForContestant($contestant));

        return round($previousTotal * ($this->carry_over_percentage / 100), 2);
    }
}
