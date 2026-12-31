<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahan kolom untuk kelola user
        Schema::table('users', function (Blueprint $table) {
            $table->string('device_id')->nullable()->index();
            $table->unsignedTinyInteger('warnings')->default(0);
        });

        // Daftar yang diblokir
        Schema::create('blacklists', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // akun, perangkat, nomor_hp
            $table->string('value');
            $table->string('reason')->nullable();
            $table->timestamps();
            $table->unique(['type', 'value']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blacklists');
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['device_id']);
            $table->dropColumn(['device_id', 'warnings']);
        });
    }
};