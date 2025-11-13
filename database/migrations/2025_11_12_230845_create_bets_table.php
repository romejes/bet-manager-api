<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sportsbook_id')
                ->constrained('sportsbooks');

            $table->decimal('odds', 6, 2);

            $table->foreignId('bet_type_id')
                ->constrained('bet_types');

            $table->decimal('stake', 10, 2);

            $table->foreignId('bet_status_id')
                ->constrained('bet_statuses');

            $table->decimal('net_profit', 10, 2)
                ->default(0);

            $table->boolean('is_live')
                ->default(false);

            $table->text('comments')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bets');
    }
};
