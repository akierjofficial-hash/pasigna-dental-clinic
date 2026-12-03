<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_schedule_lock', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary();
        });
        DB::table('booking_schedule_lock')->insert(['id' => 1]);
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_schedule_lock');
    }
};
