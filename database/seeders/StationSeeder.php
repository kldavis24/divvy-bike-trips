<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Station;
use App\Models\Trip;

class StationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Station::truncate();

        $fromStations = Trip::all()
            ->map(fn($trip) => [
                'id' => $trip->from_station_id,
                'name' => $trip->from_station_name,
            ])->unique();

        Trip::all()
            ->map(fn($trip) => [
                'id' => $trip->to_station_id,
                'name' => $trip->to_station_name,
            ])->unique()
            ->merge($fromStations)
            ->unique()
            ->each(fn($station) => Station::create([
                'id' => $station['id'],
                'name' => $station['name'],
            ]));
    }
}
