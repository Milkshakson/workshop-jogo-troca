<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MatchCompartment extends Model
{
    use HasFactory;

    protected $fillable = [
        'match_id',
        'position',
        'is_star_bonus_active',
    ];

    protected function casts(): array
    {
        return [
            'is_star_bonus_active' => 'boolean',
        ];
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(GameMatch::class, 'match_id');
    }

    public function cards(): HasMany
    {
        return $this->hasMany(MatchCompartmentCard::class);
    }

    public function faceUpCard(): HasOne
    {
        return $this->hasOne(MatchCompartmentCard::class)->where('is_purchased', false)->orderBy('position');
    }
}
