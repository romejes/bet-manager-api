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
        Schema::create('bet_selections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bet_id');
            $table->dateTime('event_date');
            $table->string("event", 200);
            $table->foreignId('competition_id');
            $table->string('pick', 150);
            $table->text('analysis');
            $table->decimal('odds', 6, 2);
            $table->foreignId('bet_status_id');
            $table->foreignId('market_id');
            $table->foreignId('bet_type_id');

            $table->foreign("competition_id")
                ->on("competitions")
                ->references("id");

            $table->foreign("bet_status_id")
                ->on("bet_statuses")
                ->references("id");

            $table->foreign("market_id")
                ->on("markets")
                ->references("id");

            $table->foreign("bet_type_id")
                ->on("bet_types")
                ->references("id");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bet_selections');
    }
};
