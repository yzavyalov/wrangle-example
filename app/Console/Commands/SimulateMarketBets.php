<?php

namespace App\Console\Commands;

use App\Models\MarketOutcome;
use App\Services\Betting\BetSimulationService;
use Illuminate\Console\Command;

class SimulateMarketBets extends Command
{
    protected $signature = 'markets:simulate-bets
        {--reset : Regenerate all simulated amounts}
        {--clear : Clear all simulated amounts}';

    protected $description =
        'Manage simulated prediction market liquidity';

    public function handle(
        BetSimulationService $service
    ): int {
        if ($this->option('reset') && $this->option('clear')) {
            $this->error(
                'Use either --reset or --clear, not both.'
            );

            return self::FAILURE;
        }

        if ($this->option('clear')) {
            $count = $service->clear();

            $this->info(
                "Cleared {$count} simulated outcomes."
            );

            return self::SUCCESS;
        }

        $count = $service->generateForAllMarkets(
            reset: (bool) $this->option('reset')
        );

        $total = MarketOutcome::query()
            ->sum('simulated_amount');

        $this->info(
            "Generated simulated amounts for {$count} outcomes."
        );

        $this->info(
            'Total simulated volume: $'
            .number_format((float) $total, 2)
        );

        return self::SUCCESS;
    }
}
