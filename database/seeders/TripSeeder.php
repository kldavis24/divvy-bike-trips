<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\Trip;

class TripSeeder extends Seeder
{
    private const BATCH_SIZE = 1000;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('trips')->truncate();

        $path = database_path('seeders/csv/Divvy_Trips_2019_Q3.csv');

        if (!File::exists($path)) {
            throw new \RuntimeException("Trips CSV not found at {$path}");
        }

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

        // DB::transaction(function () use ($path) {
        //     // Optional: disable FK checks for speed
        //     DB::statement('SET FOREIGN_KEY_CHECKS=0');

        //     $handle = fopen($path, 'r');
        //     $headers = fgetcsv($handle);

        //     $batch = [];
        //     $now = now();

        //     while (($row = fgetcsv($handle)) !== false) {
        //         $data = array_combine($headers, $row);

        //         $batch[] = [
        //             'id' => $data['trip_id'],
        //             'start_time' => $data['start_time'],
        //             'end_time' => $data['end_time'],
        //             'bike_id' => $data['bikeid'],
        //             'duration' => $data['tripduration'],
        //             'from_station_id' => $data['from_station_id'],
        //             'from_station_name' => $data['from_station_name'],
        //             'to_station_id' => $data['to_station_id'],
        //             'to_station_name' => $data['to_station_name'],
        //             'user_type' => $data['usertype'],
        //             'gender' => $data['gender'],
        //             'birth_year' => $data['birthyear'],
        //             'created_at'  => $now,
        //             'updated_at'  => $now,
        //         ];

        //         if (count($batch) >= self::BATCH_SIZE) {
        //             DB::table('trips')->insert($batch);
        //             $batch = [];
        //         }
        //     }

        //     if (! empty($batch)) {
        //         DB::table('trips')->insert($batch);
        //     }

        //     fclose($handle);

        //     DB::statement('SET FOREIGN_KEY_CHECKS=1');
        // });
    }
}
