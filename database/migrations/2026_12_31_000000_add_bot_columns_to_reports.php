<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('device_id', 36)->nullable()->index();
            $table->unsignedSmallInteger('bot_score')->nullable();
            $table->unsignedTinyInteger('bot_tier')->nullable();
            $table->string('bot_status', 20)->nullable()->index(); // lolos, ditandai, ditahan
            $table->json('bot_details')->nullable();
        });

        Schema::table('report_photos', function (Blueprint $table) {
            $table->string('photo_hash', 64)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('report_photos', function (Blueprint $table) {
            $table->dropColumn('photo_hash');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex(['device_id']);
            $table->dropIndex(['bot_status']);
            $table->dropColumn(['device_id', 'bot_score', 'bot_tier', 'bot_status', 'bot_details']);
        });
    }
};
