<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuotationCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'name',
        'description',
    ];

    public function trades(): HasMany
    {
        return $this->hasMany(QuotationCardTrade::class);
    }

    public function matches(): BelongsToMany
    {
        return $this->belongsToMany(GameMatch::class, 'match_quotation_cards', 'quotation_card_id', 'match_id')
            ->using(MatchQuotationCard::class)
            ->withTimestamps();
    }
}
