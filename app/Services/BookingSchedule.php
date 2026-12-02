<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

final class BookingSchedule
{
    public const SLOT_MINUTES = 45;
    public const BLOCKING_STATUSES = ['pending', 'upcoming', 'approved', 'confirmed', 'scheduled'];

    // Acquire before reading availability in the transaction. Chair capacity is shared across dentists.
    public static function lock(): void
    {
        DB::table('booking_schedule_lock')->where('id', 1)->update(['id' => 1]);
    }
}
