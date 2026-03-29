<?php

use App\Models\Card;
use App\Models\QuotationCard;
use App\Models\QuotationCardTradeItem;
use Database\Seeders\CardSeeder;
use Database\Seeders\QuotationCardSeeder;
use Database\Seeders\TokenColorSeeder;
use Database\Seeders\TradeSideSeeder;

it('seeds exactly ten quotation cards', function () {
    $this->seed([TokenColorSeeder::class, TradeSideSeeder::class, QuotationCardSeeder::class]);

    expect(QuotationCard::count())->toBe(10);
});

it('ensures each quotation card has at least two trades', function () {
    $this->seed([TokenColorSeeder::class, TradeSideSeeder::class, QuotationCardSeeder::class]);

    expect(QuotationCard::query()->withCount('trades')->pluck('trades_count')->every(fn (int $count) => $count >= 2))->toBeTrue();
});

it('ensures all quotation trade items reference valid colors and sides', function () {
    $this->seed([TokenColorSeeder::class, TradeSideSeeder::class, QuotationCardSeeder::class]);

    $invalidReferences = QuotationCardTradeItem::query()
        ->whereDoesntHave('tokenColor')
        ->orWhereDoesntHave('tradeSide')
        ->count();

    expect($invalidReferences)->toBe(0);
});

it('seeds exactly forty five cards', function () {
    $this->seed([TokenColorSeeder::class, CardSeeder::class]);

    expect(Card::count())->toBe(45);
});

it('ensures each card totals exactly five tokens', function () {
    $this->seed([TokenColorSeeder::class, CardSeeder::class]);

    expect(Card::query()->with('tokens')->get()->every(fn (Card $card) => $card->tokens->sum('quantity') === 5))->toBeTrue();
});

it('seeds cards with the expected star count distribution', function () {
    $this->seed([TokenColorSeeder::class, CardSeeder::class]);

    expect(Card::query()->where('star_count', 0)->count())->toBe(30)
        ->and(Card::query()->where('star_count', 1)->count())->toBe(10)
        ->and(Card::query()->where('star_count', 2)->count())->toBe(5);
});
