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
        Schema::table('traffic_hub_tokens', function (Blueprint $table) {
            $table->unsignedBigInteger('usage_count')->default(0)->after('last_used_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('traffic_hub_tokens', function (Blueprint $table) {
            $table->dropColumn('usage_count');
        });
    }
};
