<?php

namespace App\Services\Stations\DTO;

use Illuminate\Support\Collection;

final class MostConnectedStations
{
    private function __construct(private readonly array $stations)
    {
        //
    }

    public static function create(array $stations): MostConnectedStations
    {
        return new self($stations);
    }

    public function stations(): ?Collection
    {
        return collect(data_get($this->stations, 'station_ids'));
    }

    public function connections(): ?int
    {
        return data_get($this->stations, 'connections');
    }
}
