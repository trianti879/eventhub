<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {

            if (!Schema::hasColumn('events', 'start_time')) {
                $table->time('start_time')->nullable();
            }

            if (!Schema::hasColumn('events', 'end_time')) {
                $table->time('end_time')->nullable();
            }

            if (!Schema::hasColumn('events', 'poster_path')) {
                $table->string('poster_path')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'start_time',
                'end_time',
                'poster_path'
            ]);
        });
    }
};