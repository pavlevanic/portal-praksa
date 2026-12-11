<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->unsignedTinyInteger('max_team_size')->default(4)->after('description');
            $table->string('difficulty', 30)->nullable()->after('max_team_size');
            $table->string('stack')->nullable()->after('difficulty');
            $table->text('mvp')->nullable()->after('stack');
            $table->text('bonus')->nullable()->after('mvp');
            $table->json('extra')->nullable()->after('bonus');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['max_team_size', 'difficulty', 'stack', 'mvp', 'bonus', 'extra']);
        });
    }
};