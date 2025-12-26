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
        Schema::table('users', function (Blueprint $table) {
            // Add billing information columns
            $table->string('billing_name')->nullable()->after('name');
            $table->string('address')->nullable()->after('billing_name');
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');
            $table->string('postal_code')->nullable()->after('state');
            $table->string('billing_email')->nullable()->after('phone');
            $table->string('country')->nullable()->default('Nigeria')->after('billing_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'billing_name',
                'address',
                'city',
                'state',
                'postal_code',
                'billing_email',
                'country',
            ]);
        });
    }
};
