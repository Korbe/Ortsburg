<?php

namespace Database\Seeders;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Lokale Entwicklungsdaten. In Produktion den Zugang mit
     * `php artisan ortsburg:admin` anlegen.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if ($email && $password) {
            User::updateOrCreate(['email' => $email], ['name' => 'Thomas Perschon', 'password' => $password]);
        }

        if (app()->isLocal()) {
            Reservation::factory(14)->create();
            Reservation::factory(6)->confirmed()->create();
            Reservation::factory(2)->create(['status' => ReservationStatus::Declined, 'status_note' => 'Leider ausgebucht']);
        }
    }
}
