<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MatchStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function matches(): HasMany
    {
        return $this->hasMany(GameMatch::class);
    }

    public function scopeSlug(Builder $query, string $slug): Builder
    {
        return $query->where('slug', $slug);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->slug('pending');
    }

    public function scopeInProgress(Builder $query): Builder
    {
        return $query->slug('in_progress');
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->slug('completed');
    }

    public function scopeAbandoned(Builder $query): Builder
    {
        return $query->slug('abandoned');
    }
}
