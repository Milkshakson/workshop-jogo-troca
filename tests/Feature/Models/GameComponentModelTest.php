<?php

use App\Models\Card;
use App\Models\CardToken;
use App\Models\QuotationCard;
use App\Models\QuotationCardTrade;
use App\Models\QuotationCardTradeItem;
use App\Models\TokenColor;
use App\Models\TradeSide;
use Database\Seeders\TokenColorSeeder;
use Database\Seeders\TradeSideSeeder;

it('allows a quotation card to have many trades', function () {
    $quotationCard = QuotationCard::factory()->create();
    $tradeA = QuotationCardTrade::factory()->create(['quotation_card_id' => $quotationCard->id]);
    $tradeB = QuotationCardTrade::factory()->create(['quotation_card_id' => $quotationCard->id]);

    expect($quotationCard->trades)->toHaveCount(2)
        ->and($quotationCard->trades->pluck('id')->all())->toContain($tradeA->id, $tradeB->id);
});

it('returns left and right trade items correctly', function () {
    $this->seed([TokenColorSeeder::class, TradeSideSeeder::class]);

    $trade = QuotationCardTrade::factory()->create();

    $leftItem = QuotationCardTradeItem::factory()->create([
        'quotation_card_trade_id' => $trade->id,
        'trade_side_id' => TradeSide::firstWhere('slug', 'left')->id,
        'token_color_id' => TokenColor::firstWhere('slug', 'red')->id,
    ]);
    $rightItem = QuotationCardTradeItem::factory()->create([
        'quotation_card_trade_id' => $trade->id,
        'trade_side_id' => TradeSide::firstWhere('slug', 'right')->id,
        'token_color_id' => TokenColor::firstWhere('slug', 'blue')->id,
    ]);

    expect($trade->leftItems)->toHaveCount(1)
        ->and($trade->leftItems->first()->is($leftItem))->toBeTrue()
        ->and($trade->rightItems)->toHaveCount(1)
        ->and($trade->rightItems->first()->is($rightItem))->toBeTrue();
});

it('allows a card to have many tokens that total five', function () {
    $this->seed(TokenColorSeeder::class);

    $card = Card::factory()->create();
    CardToken::factory()->create(['card_id' => $card->id, 'token_color_id' => TokenColor::firstWhere('slug', 'red')->id, 'quantity' => 3]);
    CardToken::factory()->create(['card_id' => $card->id, 'token_color_id' => TokenColor::firstWhere('slug', 'blue')->id, 'quantity' => 2]);

    expect($card->tokens)->toHaveCount(2)
        ->and($card->tokens->sum('quantity'))->toBe(5);
});

it('accepts valid star count values on cards', function (int $starCount) {
    $card = Card::factory()->create(['star_count' => $starCount]);

    expect($card->star_count)->toBe($starCount);
})->with([0, 1, 2]);
