<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScoringRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'min_remaining_tokens',
        'max_remaining_tokens',
        'star_count',
        'points',
    ];

    public static function calculatePoints(int $remainingTokens, int $starCount): int
    {
        $effectiveStarCount = min(max($starCount, 0), 2);

        return (int) static::query()
            ->where('star_count', $effectiveStarCount)
            ->where('min_remaining_tokens', '<=', $remainingTokens)
            ->where(function ($query) use ($remainingTokens) {
                $query
                    ->whereNull('max_remaining_tokens')
                    ->orWhere('max_remaining_tokens', '>=', $remainingTokens);
            })
            ->orderByDesc('min_remaining_tokens')
            ->valueOrFail('points');
    }
}
