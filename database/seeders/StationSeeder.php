<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Station;

class StationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Station::truncate();

        $stations = DB::table('trips')
            ->select('from_station_id as id', 'from_station_name as name')
            ->distinct()
            ->union(
                DB::table('trips')
                    ->select('to_station_id as id', 'to_station_name as name')
                    ->distinct()
            )
            ->get();

        Station::insert(
            $stations->map(fn($station) => [
                'id'   => $station->id,
                'name' => $station->name,
                'created_at' => now(),
                'updated_at' => now(),
            ])->all()
        );
    }
}
