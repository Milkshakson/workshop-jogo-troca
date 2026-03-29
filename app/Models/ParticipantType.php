<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParticipantType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function currentMatches(): HasMany
    {
        return $this->hasMany(GameMatch::class, 'current_participant_type_id');
    }

    public function tokenInventories(): HasMany
    {
        return $this->hasMany(MatchTokenInventory::class);
    }

    public function turns(): HasMany
    {
        return $this->hasMany(MatchTurn::class);
    }

    public function purchasedCompartmentCards(): HasMany
    {
        return $this->hasMany(MatchCompartmentCard::class, 'purchased_by_participant_type_id');
    }
}
