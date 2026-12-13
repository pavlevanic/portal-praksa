<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('internship_logs', function (Blueprint $table) {
            $table->text('learned')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('internship_logs')->whereNull('learned')->update(['learned' => '']);

        Schema::table('internship_logs', function (Blueprint $table) {
            $table->text('learned')->nullable(false)->change();
        });
    }
};