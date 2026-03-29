<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\TokenColor;
use Illuminate\Database\Seeder;

class CardSeeder extends Seeder
{
    public function run(): void
    {
        $tokenColorIds = TokenColor::query()->pluck('id', 'slug');

        foreach ($this->cards() as $cardData) {
            $card = Card::updateOrCreate(
                ['number' => $cardData['number']],
                ['star_count' => $cardData['star_count']],
            );

            $card->tokens()->delete();

            foreach ($cardData['tokens'] as $slug => $quantity) {
                $card->tokens()->create([
                    'token_color_id' => $tokenColorIds[$slug],
                    'quantity' => $quantity,
                ]);
            }
        }
    }

    protected function cards(): array
    {
        $colors = ['red', 'green', 'white', 'yellow', 'blue'];
        $cards = [];
        $number = 1;

        for ($index = 0; $index < 5; $index++) {
            $cards[] = [
                'number' => $number++,
                'star_count' => 0,
                'tokens' => [$colors[$index] => 4, $colors[($index + 1) % 5] => 1],
            ];
        }

        for ($index = 0; $index < 5; $index++) {
            $cards[] = [
                'number' => $number++,
                'star_count' => 0,
                'tokens' => [$colors[$index] => 3, $colors[($index + 1) % 5] => 2],
            ];
            $cards[] = [
                'number' => $number++,
                'star_count' => 0,
                'tokens' => [$colors[$index] => 3, $colors[($index + 2) % 5] => 2],
            ];
        }

        for ($index = 0; $index < 10; $index++) {
            $cards[] = [
                'number' => $number++,
                'star_count' => 0,
                'tokens' => [
                    $colors[$index % 5] => 3,
                    $colors[($index + 1) % 5] => 1,
                    $colors[($index + 2) % 5] => 1,
                ],
            ];
        }

        for ($index = 0; $index < 10; $index++) {
            $cards[] = [
                'number' => $number++,
                'star_count' => $index < 5 ? 0 : 1,
                'tokens' => [
                    $colors[$index % 5] => 2,
                    $colors[($index + 1) % 5] => 2,
                    $colors[($index + 2) % 5] => 1,
                ],
            ];
        }

        for ($index = 0; $index < 10; $index++) {
            $cards[] = [
                'number' => $number++,
                'star_count' => $index < 5 ? 1 : 2,
                'tokens' => [
                    $colors[$index % 5] => 2,
                    $colors[($index + 1) % 5] => 1,
                    $colors[($index + 2) % 5] => 1,
                    $colors[($index + 3) % 5] => 1,
                ],
            ];
        }

        return $cards;
    }
}
