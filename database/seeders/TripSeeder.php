<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class TripSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('seeders/csv/Divvy_Trips_2019_Q3.csv');

        if (!File::exists($path)) {
            throw new RuntimeException("Trips CSV not found at {$path} - ensure you unpack the zip!");
        }

        DB::table('trips')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::statement('SET UNIQUE_CHECKS=0');

        DB::statement("
            LOAD DATA LOCAL INFILE '{$path}'
            INTO TABLE trips
            FIELDS TERMINATED BY ','
            ENCLOSED BY '\"'
            LINES TERMINATED BY '\\n'
            IGNORE 1 ROWS
            (
                id,
                start_time,
                end_time,
                bike_id,
                duration,
                from_station_id,
                from_station_name,
                to_station_id,
                to_station_name,
                user_type,
                gender,
                birth_year
            )
            SET
                created_at = NOW(),
                updated_at = NOW()
        ");

        DB::statement('SET UNIQUE_CHECKS=1');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
