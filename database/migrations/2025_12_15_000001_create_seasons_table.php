<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seasons', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "2024/2025", "Season 1"
            $table->year('year')->nullable(); // Start year
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('year');
            $table->index('is_active');
        });

        // Add season_id to match_games table
        Schema::table('match_games', function (Blueprint $table) {
            if (!Schema::hasColumn('match_games', 'season_id')) {
                $table->foreignId('season_id')->nullable()->constrained()->onDelete('cascade')->after('id');
            }
        });

        // Add season_id to leagues table (if needed for filtering)
        Schema::table('leagues', function (Blueprint $table) {
            if (!Schema::hasColumn('leagues', 'season_id')) {
                $table->foreignId('season_id')->nullable()->constrained()->onDelete('cascade')->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leagues', function (Blueprint $table) {
            if (Schema::hasColumn('leagues', 'season_id')) {
                $table->dropForeignIdFor('Season');
                $table->dropColumn('season_id');
            }
        });

        Schema::table('match_games', function (Blueprint $table) {
            if (Schema::hasColumn('match_games', 'season_id')) {
                $table->dropForeignIdFor('Season');
                $table->dropColumn('season_id');
            }
        });

        Schema::dropIfExists('seasons');
    }
};
