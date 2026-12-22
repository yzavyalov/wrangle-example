<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('market_outcomes', function (Blueprint $table) {
            $table->decimal('simulated_amount', 12, 2)
                ->nullable()
                ->after('is_winner');
        });
    }

    public function down(): void
    {
        Schema::table('market_outcomes', function (Blueprint $table) {
            $table->dropColumn('simulated_amount');
        });
    }
};
