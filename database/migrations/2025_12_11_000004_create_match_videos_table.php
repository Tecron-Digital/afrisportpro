<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('match_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('match_games')->onDelete('cascade');
            $table->enum('type', ['live', 'highlight'])->default('highlight');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('youtube_url'); // YouTube embed URL (unlisted/private)
            $table->string('youtube_video_id'); // For easy reference
            $table->enum('status', ['coming_soon', 'available', 'archived'])->default('available');
            $table->boolean('is_premium')->default(true); // Require subscription
            $table->dateTime('published_at')->nullable();
            $table->dateTime('archived_at')->nullable();
            $table->timestamps();
            
            $table->index('match_id');
            $table->index('type');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_videos');
    }
};
