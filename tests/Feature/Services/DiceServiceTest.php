<?php

use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\TokenColor;
use App\Models\User;
use App\Services\DiceService;
use App\Services\MatchInitializationService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createDiceServiceMatch(string $currentParticipant = 'player', bool $hasActed = false): GameMatch
{
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $participantId = ParticipantType::query()->where('slug', $currentParticipant)->valueOrFail('id');

    $match->update([
        'current_participant_type_id' => $participantId,
        'has_acted_this_turn' => $hasActed,
    ]);

    return $match->fresh(['tokenInventories.tokenColor', 'turns.turnActionType']);
}

it('returns a valid color slug or free when rolling the dice', function () {
    $result = app(DiceService::class)->roll();

    expect($result)->toBeIn(['red', 'green', 'white', 'yellow', 'blue', 'free']);
});

it('increases token quantity by one for the rolled color', function () {
    $match = createDiceServiceMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $redColorId = TokenColor::query()->where('slug', 'red')->valueOrFail('id');

    app(DiceService::class)->applyRoll($match, $playerId, 'red');

    expect($match->fresh()->tokenInventories()
        ->where('participant_type_id', $playerId)
        ->where('token_color_id', $redColorId)
        ->valueOrFail('quantity'))
        ->toBe(1);
});

it('creates a turn record with the correct action type and data', function () {
    $match = createDiceServiceMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $greenColorId = TokenColor::query()->where('slug', 'green')->valueOrFail('id');

    app(DiceService::class)->applyRoll($match, $playerId, 'green');

    $turn = $match->fresh('turns.turnActionType')->turns->sole();

    expect($turn->turnActionType->slug)->toBe('roll_dice')
        ->and($turn->action_data)->toBe([
            'dice_result' => 'green',
            'token_color_id' => $greenColorId,
        ]);
});

it('sets has acted this turn to true after applying the roll', function () {
    $match = createDiceServiceMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    app(DiceService::class)->applyRoll($match, $playerId, 'blue');

    expect($match->fresh()->has_acted_this_turn)->toBeTrue();
});

it('fails if the participant has already acted this turn', function () {
    $match = createDiceServiceMatch(hasActed: true);
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    expect(fn () => app(DiceService::class)->applyRoll($match, $playerId, 'yellow'))
        ->toThrow(ValidationException::class);

    expect($match->fresh()->turns()->count())->toBe(0)
        ->and($match->fresh()->has_acted_this_turn)->toBeTrue();
});

it('fails if it is not the participants turn', function () {
    $match = createDiceServiceMatch(currentParticipant: 'ai');
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    expect(fn () => app(DiceService::class)->applyRoll($match, $playerId, 'white'))
        ->toThrow(ValidationException::class);

    expect($match->fresh()->turns()->count())->toBe(0)
        ->and($match->fresh()->has_acted_this_turn)->toBeFalse();
});

it('requires a separate color choice before applying a free roll', function () {
    $match = createDiceServiceMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    expect(fn () => app(DiceService::class)->applyRoll($match, $playerId, 'free'))
        ->toThrow(ValidationException::class);

    expect($match->fresh()->turns()->count())->toBe(0)
        ->and($match->fresh()->has_acted_this_turn)->toBeFalse();
});
