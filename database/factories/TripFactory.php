<?php

namespace Database\Factories;

use App\Models\Station;
use RuntimeException;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        if (Station::count() < 2) {
            Station::factory(2)->create();
        }

        $from = Station::inRandomOrder()->first();
        $to = Station::whereKeyNot($from->id)->inRandomOrder()->first();

        $hours = rand(1, 8);
        $minutes = rand(1, 59);
        $seconds = rand(1, 59);

        $now = now();
        $startTime = $now->minus(hours: $hours, minutes: $minutes, seconds: $seconds);

        return [
            'start_time' => $startTime->format('Y-m-d h:i:s'),
            'end_time' => $now->format('Y-m-d h:i:s'),
            'bike_id' => fake()->numberBetween(100, 3000),
            'duration' => number_format((float)$startTime->diffInSeconds($now), 1, '.', ''),
            'from_station_id' => $from->id,
            'from_station_name' => $from->name,
            'to_station_id' => $to->id,
            'to_station_name' => $to->name,
            'user_type' => 'Customer',
            'gender' => collect(['Male', 'Female'])->random(),
            'birth_year' => fake()->year(),
        ];
    }

    public function fromStation(Station $station)
    {
        return $this->state(fn() => [
            'from_station_id' => $station->id,
            'from_station_name' => $station->name,
        ]);
    }

    public function toStation(Station $station)
    {
        return $this->state(fn() => [
            'to_station_id' => $station->id,
            'to_station_name' => $station->name,
        ]);
    }

    public function toDifferentStationThan(Station $from): static
    {
        return $this->state(function (array $attributes) use ($from) {
            $to = Station::whereKeyNot($from->id)->inRandomOrder()->first();

            if (!$to) {
                throw new RuntimeException(
                    'toDifferentStationThan() requires at least two stations in the database.'
                );
            }

            return [
                'to_station_id' => $to->id,
                'to_station_name' => $to->name,
            ];
        });
    }

    public function fromDifferentStationThan(Station $from): static
    {
        return $this->state(function (array $attributes) use ($from) {
            $from = Station::whereKeyNot($from->id)->inRandomOrder()->first();

            if (!$from) {
                throw new RuntimeException(
                    'toDifferentStationThan() requires at least two stations in the database.'
                );
            }

            return [
                'from_station_id' => $from->id,
                'from_station_name' => $from->name,
            ];
        });
    }
}
