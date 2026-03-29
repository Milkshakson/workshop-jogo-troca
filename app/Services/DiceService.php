<?php

namespace App\Services;

use App\Models\GameMatch;
use App\Models\TokenColor;
use App\Models\TurnActionType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DiceService
{
    /**
     * @var array<int, string>
     */
    private const VALID_ROLL_RESULTS = ['red', 'green', 'white', 'yellow', 'blue', 'free'];

    public function roll(): string
    {
        return fake()->randomElement(self::VALID_ROLL_RESULTS);
    }

    public function applyRoll(GameMatch $match, int $participantTypeId, string $colorSlug): void
    {
        $this->ensureCanAct($match, $participantTypeId);

        if ($colorSlug === 'free') {
            throw ValidationException::withMessages([
                'color' => 'Ao rolar livre, você precisa escolher uma cor antes de aplicar a ficha.',
            ]);
        }

        $tokenColor = TokenColor::query()->firstWhere('slug', $colorSlug);

        if (! $tokenColor) {
            throw ValidationException::withMessages([
                'color' => 'A cor selecionada para a rolagem é inválida.',
            ]);
        }

        $rollActionTypeId = TurnActionType::query()->where('slug', 'roll_dice')->valueOrFail('id');

        DB::transaction(function () use ($colorSlug, $match, $participantTypeId, $rollActionTypeId, $tokenColor): void {
            $inventory = $match->tokenInventories()
                ->where('participant_type_id', $participantTypeId)
                ->where('token_color_id', $tokenColor->id)
                ->firstOrFail();

            $inventory->increment('quantity');

            $match->turns()->create([
                'turn_number' => $match->current_turn_number,
                'participant_type_id' => $participantTypeId,
                'turn_action_type_id' => $rollActionTypeId,
                'action_data' => [
                    'dice_result' => $colorSlug,
                    'token_color_id' => $tokenColor->id,
                ],
            ]);

            $match->update([
                'has_acted_this_turn' => true,
            ]);
        });
    }

    private function ensureCanAct(GameMatch $match, int $participantTypeId): void
    {
        if ($match->matchStatus()->where('slug', 'completed')->exists()) {
            throw ValidationException::withMessages([
                'match' => 'A partida já foi encerrada.',
            ]);
        }

        if ($match->current_participant_type_id !== $participantTypeId) {
            throw ValidationException::withMessages([
                'participant' => 'Não é a vez deste participante.',
            ]);
        }

        if ($match->has_acted_this_turn) {
            throw ValidationException::withMessages([
                'turn' => 'Este participante já realizou a ação principal deste turno.',
            ]);
        }
    }
}
