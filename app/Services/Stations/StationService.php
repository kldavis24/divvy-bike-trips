<?php

namespace App\Services\Stations;

use App\Models\Station;
use App\Services\Stations\DTO\MostConnectedStations;
use Illuminate\Support\Collection;

class StationService
{
    public function getMostDeparted(): Collection
    {
        return Station::mostDeparted();
    }

    public function getMostArrived(): Collection
    {
        return Station::mostArrived();
    }

    public function getMostDeparturesToOtherStation(): Collection
    {
        return Station::mostDeparturesToOtherStation();
    }

    public function getMostConnected(): MostConnectedStations
    {
        $stations = Station::mostConnected();

        return MostConnectedStations::create($stations);
    }
}
