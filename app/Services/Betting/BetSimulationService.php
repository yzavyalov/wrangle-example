<?php

namespace App\Services\Betting;

use App\Models\Market;
use App\Models\MarketOutcome;
use Illuminate\Database\Eloquent\Builder;

class BetSimulationService
{
    public const MIN_AMOUNT = 50;

    public const MAX_AMOUNT = 5000;

    public function generateAmount(): int
    {
        return random_int(
            self::MIN_AMOUNT,
            self::MAX_AMOUNT
        );
    }

    public function generateForMarket(
        Market $market,
        bool $reset = false
    ): int {
        return $this->generate(
            MarketOutcome::query()
                ->where('market_id', $market->id),
            $reset
        );
    }

    public function generateForAllMarkets(
        bool $reset = false
    ): int {
        return $this->generate(
            MarketOutcome::query(),
            $reset
        );
    }

    private function generate(
        Builder $query,
        bool $reset
    ): int {
        $count = 0;

        if (! $reset) {
            $query->whereNull('simulated_amount');
        }

        $query->chunkById(500, function ($outcomes) use (
            &$count,
            $reset
        ) {
            foreach ($outcomes as $outcome) {
                $update = MarketOutcome::query()
                    ->whereKey($outcome->id);

                if (! $reset) {
                    $update->whereNull('simulated_amount');
                }

                $count += $update->update([
                    'simulated_amount' =>
                        $this->generateAmount(),
                ]);
            }
        });

        return $count;
    }

    public function clear(): int
    {
        return MarketOutcome::query()
            ->whereNotNull('simulated_amount')
            ->update([
                'simulated_amount' => null,
            ]);
    }
}
