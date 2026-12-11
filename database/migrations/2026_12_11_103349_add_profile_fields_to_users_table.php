<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name_cyrillic', 150)->nullable();
            $table->string('index_number', 30)->nullable()->unique();
            $table->timestamp('profile_completed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['index_number']);
            $table->dropColumn(['name_cyrillic', 'index_number', 'profile_completed_at']);
        });
    }
};