<?php

use App\Models\GameMatch;
use App\Models\MatchCompartment;
use App\Models\MatchCompartmentCard;
use App\Models\MatchTokenInventory;
use App\Models\MatchTurn;
use App\Models\ParticipantType;
use App\Models\TokenColor;
use Illuminate\Database\QueryException;

it('creates a game match with required fields', function () {
    $match = GameMatch::factory()->create();

    expect($match->exists)->toBeTrue()
        ->and($match->user)->not->toBeNull()
        ->and($match->difficultyTier)->not->toBeNull()
        ->and($match->matchStatus)->not->toBeNull();
});

it('returns the expected game match relationships', function () {
    $match = GameMatch::factory()->create();
    MatchCompartment::factory()->create(['match_id' => $match->id, 'position' => 1]);
    MatchCompartment::factory()->create(['match_id' => $match->id, 'position' => 2]);
    MatchTurn::factory()->count(2)->create(['match_id' => $match->id]);
    MatchTokenInventory::factory()->count(2)->create(['match_id' => $match->id]);

    expect($match->fresh()->user)->not->toBeNull()
        ->and($match->difficultyTier)->not->toBeNull()
        ->and($match->compartments)->toHaveCount(2)
        ->and($match->turns)->toHaveCount(2)
        ->and($match->tokenInventories)->toHaveCount(2);
});

it('returns the first unpurchased face up card by position', function () {
    $compartment = MatchCompartment::factory()->create();
    MatchCompartmentCard::factory()->create([
        'match_compartment_id' => $compartment->id,
        'position' => 1,
        'is_purchased' => true,
        'purchased_by_participant_type_id' => ParticipantType::factory(),
        'purchased_at' => now(),
    ]);
    $expectedCard = MatchCompartmentCard::factory()->create([
        'match_compartment_id' => $compartment->id,
        'position' => 2,
    ]);
    MatchCompartmentCard::factory()->create([
        'match_compartment_id' => $compartment->id,
        'position' => 3,
    ]);

    expect($compartment->faceUpCard)->not->toBeNull()
        ->and($compartment->faceUpCard->is($expectedCard))->toBeTrue();
});

it('enforces unique match participant and color combinations in token inventories', function () {
    $match = GameMatch::factory()->create();
    $participant = ParticipantType::factory()->create();
    $color = TokenColor::factory()->create();

    MatchTokenInventory::factory()->create([
        'match_id' => $match->id,
        'participant_type_id' => $participant->id,
        'token_color_id' => $color->id,
    ]);

    expect(fn () => MatchTokenInventory::factory()->create([
        'match_id' => $match->id,
        'participant_type_id' => $participant->id,
        'token_color_id' => $color->id,
    ]))->toThrow(QueryException::class);
});

it('casts match turn action data to array', function () {
    $turn = MatchTurn::factory()->create([
        'action_data' => ['dice_result' => 'blue', 'token_color_id' => 5],
    ]);

    expect($turn->action_data)->toBeArray()
        ->and($turn->action_data['dice_result'])->toBe('blue');
});
