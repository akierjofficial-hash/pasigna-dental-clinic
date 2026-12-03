<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Support\Facades\DB;

final class BookingSchedule
{
    public const SLOT_MINUTES = 45;
    public const BLOCKING_STATUSES = ['pending', 'upcoming', 'approved', 'confirmed', 'scheduled'];

    public static function uniqueDentistName(?int $doctorId): ?string
    {
        if (!$doctorId) return null;

        $doctor = Doctor::find($doctorId);
        $name = mb_strtolower(trim((string) $doctor?->name));
        if ($name === '') return null;

        return Doctor::whereRaw('LOWER(TRIM(name)) = ?', [$name])->count() === 1 ? $name : null;
    }

    public static function isForDentist(Appointment $appointment, int $doctorId, ?string $uniqueName): bool
    {
        if ($appointment->doctor_id !== null) {
            return (int) $appointment->doctor_id === $doctorId;
        }

        return $uniqueName !== null && mb_strtolower(trim((string) $appointment->dentist_name)) === $uniqueName;
    }

    // Acquire before reading availability in the transaction. Chair capacity is shared across dentists.
    public static function lock(): void
    {
        DB::table('booking_schedule_lock')->where('id', 1)->update(['id' => 1]);
    }
}
