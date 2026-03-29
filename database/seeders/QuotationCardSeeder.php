<?php

namespace Database\Seeders;

use App\Models\QuotationCard;
use App\Models\TokenColor;
use App\Models\TradeSide;
use Illuminate\Database\Seeder;

class QuotationCardSeeder extends Seeder
{
    public function run(): void
    {
        $tokenColorIds = TokenColor::query()->pluck('id', 'slug');
        $tradeSideIds = TradeSide::query()->pluck('id', 'slug');

        foreach ($this->cards() as $cardData) {
            $quotationCard = QuotationCard::updateOrCreate(
                ['number' => $cardData['number']],
                [
                    'name' => $cardData['name'],
                    'description' => $cardData['description'],
                ],
            );

            $quotationCard->trades()->delete();

            foreach ($cardData['trades'] as $index => $tradeData) {
                $trade = $quotationCard->trades()->create([
                    'sort_order' => $index + 1,
                ]);

                foreach (['left', 'right'] as $side) {
                    foreach ($tradeData[$side] as $slug => $quantity) {
                        $trade->items()->create([
                            'trade_side_id' => $tradeSideIds[$side],
                            'token_color_id' => $tokenColorIds[$slug],
                            'quantity' => $quantity,
                        ]);
                    }
                }
            }
        }
    }

    protected function cards(): array
    {
        return [
            [
                'number' => 1,
                'name' => 'Cotacao 1',
                'description' => 'Trocas amplas partindo do vermelho.',
                'trades' => [
                    ['left' => ['red' => 1], 'right' => ['white' => 2]],
                    ['left' => ['blue' => 1], 'right' => ['yellow' => 1, 'green' => 1]],
                    ['left' => ['yellow' => 1], 'right' => ['red' => 1, 'white' => 1]],
                ],
            ],
            [
                'number' => 2,
                'name' => 'Cotacao 2',
                'description' => 'Combina azul com ganhos cruzados.',
                'trades' => [
                    ['left' => ['blue' => 1], 'right' => ['white' => 1, 'yellow' => 1]],
                    ['left' => ['green' => 1], 'right' => ['red' => 1, 'blue' => 1]],
                    ['left' => ['white' => 2], 'right' => ['green' => 1]],
                ],
            ],
            [
                'number' => 3,
                'name' => 'Cotacao 3',
                'description' => 'Verde favorece cadeias de duas cores.',
                'trades' => [
                    ['left' => ['green' => 1], 'right' => ['blue' => 1, 'red' => 1]],
                    ['left' => ['yellow' => 2], 'right' => ['white' => 1]],
                    ['left' => ['white' => 1], 'right' => ['green' => 1, 'yellow' => 1]],
                ],
            ],
            [
                'number' => 4,
                'name' => 'Cotacao 4',
                'description' => 'Branco gera distribuições balanceadas.',
                'trades' => [
                    ['left' => ['white' => 1], 'right' => ['red' => 1, 'yellow' => 1]],
                    ['left' => ['red' => 2], 'right' => ['blue' => 1]],
                    ['left' => ['green' => 1], 'right' => ['white' => 1, 'blue' => 1]],
                ],
            ],
            [
                'number' => 5,
                'name' => 'Cotacao 5',
                'description' => 'Amarelo abre caminhos de recompensa alta.',
                'trades' => [
                    ['left' => ['yellow' => 1], 'right' => ['green' => 1, 'white' => 1]],
                    ['left' => ['blue' => 2], 'right' => ['red' => 1]],
                    ['left' => ['red' => 1], 'right' => ['yellow' => 1, 'blue' => 1]],
                ],
            ],
            [
                'number' => 6,
                'name' => 'Cotacao 6',
                'description' => 'Trocas com custo duplo e retorno concentrado.',
                'trades' => [
                    ['left' => ['red' => 1, 'blue' => 1], 'right' => ['green' => 2]],
                    ['left' => ['white' => 1], 'right' => ['yellow' => 2]],
                    ['left' => ['green' => 1], 'right' => ['red' => 1, 'white' => 1]],
                ],
            ],
            [
                'number' => 7,
                'name' => 'Cotacao 7',
                'description' => 'Aposta em reversões rápidas.',
                'trades' => [
                    ['left' => ['green' => 1, 'yellow' => 1], 'right' => ['blue' => 2]],
                    ['left' => ['red' => 1], 'right' => ['white' => 1, 'green' => 1]],
                    ['left' => ['white' => 1, 'blue' => 1], 'right' => ['yellow' => 2]],
                ],
            ],
            [
                'number' => 8,
                'name' => 'Cotacao 8',
                'description' => 'Cartao de pressao para fichas claras.',
                'trades' => [
                    ['left' => ['white' => 2], 'right' => ['red' => 1, 'blue' => 1]],
                    ['left' => ['yellow' => 1], 'right' => ['green' => 1, 'red' => 1]],
                    ['left' => ['blue' => 1], 'right' => ['white' => 1, 'yellow' => 1]],
                ],
            ],
            [
                'number' => 9,
                'name' => 'Cotacao 9',
                'description' => 'Trocas de tres cores em fluxo curto.',
                'trades' => [
                    ['left' => ['blue' => 1, 'yellow' => 1], 'right' => ['white' => 2]],
                    ['left' => ['green' => 1], 'right' => ['red' => 1, 'yellow' => 1]],
                    ['left' => ['red' => 1, 'white' => 1], 'right' => ['blue' => 2]],
                ],
            ],
            [
                'number' => 10,
                'name' => 'Cotacao 10',
                'description' => 'Fechamento agressivo para finais de partida.',
                'trades' => [
                    ['left' => ['green' => 2], 'right' => ['white' => 1, 'blue' => 1]],
                    ['left' => ['red' => 1], 'right' => ['yellow' => 1, 'green' => 1]],
                    ['left' => ['white' => 1], 'right' => ['red' => 1, 'blue' => 1]],
                ],
            ],
        ];
    }
}
