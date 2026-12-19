<?php

namespace Database\Factories;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    public function definition(): array
    {
        // nächster Donnerstag–Sonntag innerhalb der nächsten Wochen
        $date = now()->addDays(fake()->numberBetween(1, 40));
        while (! in_array($date->dayOfWeekIso, [4, 5, 6, 7], true)) {
            $date->addDay();
        }

        return [
            'date' => $date->toDateString(),
            'time' => fake()->randomElement(['11:30', '12:00', '12:30', '13:00', '18:00', '18:30', '19:00', '19:30', '20:00']),
            'guests' => fake()->numberBetween(2, 8),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '0664 '.fake()->numerify('#######'),
            'message' => fake()->optional(0.3)->randomElement(['Mit Kinderwagen', 'Geburtstag – gerne ein ruhiger Tisch', 'Wenn möglich auf der Terrasse', 'Ein Gast ist Vegetarier']),
            'status' => ReservationStatus::Pending,
            'source' => 'web',
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn () => ['status' => ReservationStatus::Confirmed]);
    }

    public function on(string $date, string $time = '18:00'): static
    {
        return $this->state(fn () => ['date' => $date, 'time' => $time]);
    }
}
