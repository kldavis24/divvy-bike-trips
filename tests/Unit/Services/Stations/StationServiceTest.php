<?php

namespace Tests\Unit\Services\Stations;

use App\Models\Station;
use App\Models\Trip;
use App\Services\Stations\StationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
//use PHPUnit\Framework\TestCase;
// ^^^ you might need this if you use artisan serve instead of sail

class StationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function testGetMostDeparted()
    {
        $stations = Station::factory(40)->create();

        Trip::factory(50)->create();

        $topTenStations = $stations->take(10);

        foreach ($topTenStations as $station) {
            Trip::factory(10)
                ->fromStation($station)
                ->toDifferentStationThan($station)
                ->create();
        }

        $this->assertEquals(40, Station::count());
        $this->assertEquals(150, Trip::count());

        $mostDeparted = (new StationService())->getMostDeparted();

        $this->assertCount(10, $mostDeparted);

        $this->assertEqualsCanonicalizing(
            $topTenStations->pluck('id')->all(),
            $mostDeparted->pluck('id')->all()
        );
    }

    public function testGetMostArrived()
    {
        $stations = Station::factory(40)->create();

        Trip::factory(50)->create();

        $topTenStations = $stations->take(10);

        foreach ($topTenStations as $station) {
            Trip::factory(10)
                ->toStation($station)
                ->fromDifferentStationThan($station)
                ->create();
        }

        $this->assertEquals(40, Station::count());
        $this->assertEquals(150, Trip::count());

        $mostArrived = (new StationService())->getMostArrived();

        $this->assertCount(10, $mostArrived);

        $this->assertEqualsCanonicalizing(
            $topTenStations->pluck('id')->all(),
            $mostArrived->pluck('id')->all()
        );
    }

    public function testGetMostDeparturesToOtherStation()
    {
        $stations = Station::factory(100)->create();

        $topTenStations = $stations->take(10);

        foreach ($topTenStations as $station) {
            Trip::factory(20)->create([
                'from_station_id' => $station->id,
                'to_station_id'   => $stations
                    ->where('id', '!=', $station->id)
                    ->random()
                    ->id,
            ]);
        }

        // All remaining stations get fewer departures (e.g. 1)
        $stations->skip(10)->each(function ($station) use ($stations) {
            Trip::factory()->create([
                'from_station_id' => $station->id,
                'to_station_id'   => $stations
                    ->where('id', '!=', $station->id)
                    ->random()
                    ->id,
            ]);
        });

        $this->assertEquals(100, Station::count());
        $this->assertEquals((10 * 20) + 90, Trip::count());

        $result = (new StationService())->getMostDeparturesToOtherStation();

        $this->assertCount(10, $result);

        $this->assertEquals(
            $topTenStations->pluck('id')->values()->all(),
            $result->pluck('id')->values()->all()
        );
    }

    public function testGetMostConnected()
    {
        $stations = Station::factory(40)->create();

        [$stationA, $stationB] = $stations->take(2)->values();

        // Create 20 total connections between A and B (both directions)
        Trip::factory(10)
            ->fromStation($stationA)
            ->toStation($stationB)
            ->create();

        Trip::factory(10)
            ->fromStation($stationB)
            ->toStation($stationA)
            ->create();

        // Noise: other stations have fewer connections
        $stations->skip(2)->each(function ($station) use ($stations) {
            Trip::factory()
                ->fromStation($station)
                ->toDifferentStationThan($station)
                ->create();
        });

        $this->assertEquals(40, Station::count());
        $this->assertEquals(20 + 38, Trip::count());

        $result = (new StationService())->getMostConnected();

        $this->assertEquals(
            [
                'station_ids' => collect([$stationA->id, $stationB->id])->sort()->values()->all(),
                'connections' => 20,
            ],
            [
                'station_ids' => collect($result->stations())->sort()->values()->all(),
                'connections' => $result->connections(),
            ]
        );
    }
}
