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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('position'); // Ensure position column exists
            $table->integer('age'); // Add age column
            $table->unsignedBigInteger('team_id');
            $table->foreign('team_id')->references('id')->on('teams')->onDelete('cascade');
            $table->timestamps();

            // New fields
            $table->integer('height')->nullable();
            $table->integer('weight')->nullable();
            $table->string('preferred_foot')->nullable();
            $table->date('dob')->nullable();
            $table->string('country')->nullable();
            $table->integer('number')->nullable();
            $table->date('joined_at')->nullable();
            $table->date('contract_until')->nullable();
            $table->string('photo_url')->nullable();
            $table->integer('appearances')->nullable();
            $table->integer('goals')->nullable();
            $table->integer('tackles')->nullable();
            $table->integer('passes')->nullable();
            $table->integer('assists')->nullable();
            $table->integer('yellow_cards')->nullable();
            $table->integer('red_cards')->nullable();
            $table->integer('clean_sheets')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
