<?php

use App\Livewire\Pages\Arena\MatchBoard;
use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\User;
use App\Services\DiceService;
use App\Services\MatchInitializationService;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createRollDiceMatch(User $user, string $currentParticipant = 'player', bool $hasActed = false): GameMatch
{
    $match = app(MatchInitializationService::class)->createMatch(
        $user,
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $participantId = ParticipantType::query()->where('slug', $currentParticipant)->valueOrFail('id');

    $match->update([
        'current_participant_type_id' => $participantId,
        'has_acted_this_turn' => $hasActed,
    ]);

    return $match->fresh();
}

function bindDeterministicDiceService(string $result): void
{
    app()->instance(DiceService::class, new class($result) extends DiceService
    {
        public function __construct(private readonly string $result) {}

        public function roll(): string
        {
            return $this->result;
        }
    });
}

it('allows the player to roll the dice on their turn via livewire', function () {
    $user = User::factory()->create();
    $match = createRollDiceMatch($user);

    bindDeterministicDiceService('red');

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('rollDice')
        ->assertSet('lastRollResult', 'red')
        ->assertSee('Resultado do dado')
        ->assertSee('Vermelha');

    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    expect($match->fresh()->has_acted_this_turn)->toBeTrue()
        ->and($match->fresh()->turns()->count())->toBe(1)
        ->and((int) $match->fresh()->tokenInventories()->where('participant_type_id', $playerId)->sum('quantity'))->toBe(1);
});

it('updates the token inventory in the ui after rolling the dice', function () {
    $user = User::factory()->create();
    $match = createRollDiceMatch($user);

    bindDeterministicDiceService('blue');

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('rollDice')
        ->assertSee('Azul')
        ->assertSee('01')
        ->assertSeeHtml('data-token-color="blue"')
        ->assertSeeHtml('data-token-quantity="1"');
});

it('disables further rolling after the dice is rolled', function () {
    $user = User::factory()->create();
    $match = createRollDiceMatch($user);

    bindDeterministicDiceService('green');

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('rollDice')
        ->assertSee('Ação principal já executada.');
});

it('shows the color selection modal when the roll result is free', function () {
    $user = User::factory()->create();
    $match = createRollDiceMatch($user);

    bindDeterministicDiceService('free');

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('rollDice')
        ->assertSet('lastRollResult', 'free')
        ->assertSet('showFreeRollColorModal', true)
        ->assertSee('Escolha a cor da ficha');

    expect($match->fresh()->has_acted_this_turn)->toBeFalse()
        ->and($match->fresh()->turns()->count())->toBe(0);
});

it('applies the selected color correctly after a free roll', function () {
    $user = User::factory()->create();
    $match = createRollDiceMatch($user);

    bindDeterministicDiceService('free');

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('rollDice')
        ->call('chooseFreeRollColor', 'yellow')
        ->assertSet('showFreeRollColorModal', false)
        ->assertSee('Livre');

    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $turn = $match->fresh('turns')->turns->sole();

    expect($match->fresh()->has_acted_this_turn)->toBeTrue()
        ->and((int) $match->fresh()->tokenInventories()->where('participant_type_id', $playerId)->sum('quantity'))->toBe(1)
        ->and($turn->action_data)->toMatchArray([
            'dice_result' => 'free',
            'color_chosen' => 'yellow',
        ]);
});

it('does not allow the player to roll on the ai turn', function () {
    $user = User::factory()->create();
    $match = createRollDiceMatch($user, currentParticipant: 'ai');

    bindDeterministicDiceService('red');

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('rollDice')
        ->assertSee('Não é possível lançar o dado neste momento.');

    expect($match->fresh()->turns()->count())->toBe(0)
        ->and($match->fresh()->has_acted_this_turn)->toBeFalse();
});

it('does not allow the player to roll after already acting this turn', function () {
    $user = User::factory()->create();
    $match = createRollDiceMatch($user, hasActed: true);

    bindDeterministicDiceService('white');

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('rollDice')
        ->assertSee('Não é possível lançar o dado neste momento.');

    expect($match->fresh()->turns()->count())->toBe(0)
        ->and($match->fresh()->has_acted_this_turn)->toBeTrue();
});
