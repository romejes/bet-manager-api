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
        Schema::create('bet_builder_selections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bet_selection_id');
            $table->foreignId('market_id');
            $table->string('pick', 150);

            $table->foreign("bet_selection_id")
                ->on("bet_selections")
                ->references("id");

            $table->foreign("market_id")
                ->on("markets")
                ->references("id");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bet_builder_selections');
    }
};
