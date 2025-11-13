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
        Schema::create('competition_scopes', function (Blueprint $table) {
            $table->id();
            $table->string("name", 100);
            $table->timestamps();
        });

        Schema::table("competitions", function (Blueprint $table) {
            $table->foreignId("competition_scope_id")
                ->after("name");

            $table->foreign("competition_scope_id")
                ->on("competition_scopes")
                ->references("id");

            $table->dropUnique("competitions_name_unique");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("competitions", function (Blueprint $table) {
            $table->dropForeign(["competition_scope_id"]);
            $table->dropColumn("competition_scope_id");

            $table->unique("name");
        });

        Schema::dropIfExists('competition_scopes');
    }
};
