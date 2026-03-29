<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Table(incrementing: true)]
class MatchQuotationCard extends Pivot
{
    protected $fillable = [
        'match_id',
        'quotation_card_id',
    ];
}
