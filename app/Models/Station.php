<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Station extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Return all Trips from the instantiated Station.
     *
     * @return HasMany
     */
    public function tripsFrom(): HasMany
    {
        return $this->hasMany(Trip::class, 'from_station_id');
    }

    /**
     * Fetch the all Trips to the instantiated Station.
     *
     * @return HasMany
     */
    public function tripsTo(): HasMany
    {
        return $this->hasMany(Trip::class, 'to_station_id');
    }

    /**
     * Fetch the Stations which have the most departures, with departure counts.
     *
     * @return Collection
     */
    public static function mostDeparted(): Collection
    {
        return Cache::remember(
            'most_departed_station',
            now()->addHour(),
            fn() =>
            DB::table('trips')
                ->join('stations', 'stations.id', '=', 'trips.from_station_id')
                ->select(
                    'stations.id',
                    'stations.name',
                    DB::raw('COUNT(*) as departures')
                )
                ->groupBy('stations.id', 'stations.name')
                ->orderByDesc('departures')
                ->limit(10)
                ->get()

        );
    }

    /**
     * Fetch the Stations which have the most arrivals, with arrival counts.
     *
     * @return Collection
     */
    public static function mostArrived(): Collection
    {
        return Cache::remember(
            'most_arrived_station',
            now()->addHours(1),
            fn() =>
            DB::table('trips')
                ->join('stations', 'stations.id', '=', 'trips.to_station_id')
                ->select(
                    'stations.id',
                    'stations.name',
                    DB::raw('COUNT(*) as arrivals')
                )
                ->groupBy('stations.id', 'stations.name')
                ->orderByDesc('arrivals')
                ->limit(10)
                ->get()
        );
    }

    /**
     * Fetch the Stations which have the most departures to
     * a single other station, with the departure counts.
     *
     * @return Collection
     */
    public static function mostDeparturesToOtherStation(): Collection
    {
        return Cache::remember(
            'most_departed_to_other_station',
            now()->addHour(),
            fn() =>
            DB::table('trips')
                ->join('stations', 'stations.id', '=', 'trips.from_station_id')
                ->select(
                    'stations.id',
                    'stations.name',
                    DB::raw('COUNT(*) as departures')
                )
                ->whereColumn('trips.from_station_id', '!=', 'trips.to_station_id')
                ->groupBy('stations.id', 'stations.name')
                ->orderByDesc('departures')
                ->limit(10)
                ->get()

        );
    }

    /**
     * Fetch the Stations which have the most
     * Trips between them, in either direction.
     *
     * Returns an array of both station ids, and the count like so:
     * [
     *   'station_ids' => [1, 2],
     *   'connections' => 20,
     * ]
     *
     * @return array
     */
    public static function mostConnected(): array
    {
        return Cache::remember(
            'most_connected_stations',
            now()->addHour(),
            function () {
                $row = DB::table('trips')
                    ->join('stations as s1', 's1.id', '=', 'trips.from_station_id')
                    ->join('stations as s2', 's2.id', '=', 'trips.to_station_id')
                    ->selectRaw(
                        'LEAST(s1.id, s2.id) AS station_a,
                        GREATEST(s1.id, s2.id) AS station_b,
                        s1.name AS station_a_name,
                        s2.name AS station_b_name,
                        COUNT(*) AS connections'
                    )
                    ->whereColumn('trips.from_station_id', '!=', 'trips.to_station_id')
                    ->groupBy(
                        'station_a',
                        'station_b',
                        'station_a_name',
                        'station_b_name'
                    )
                    ->orderByDesc('connections')
                    ->limit(1)
                    ->first();

                if (! $row) {
                    return [];
                }

                return [
                    'station_ids'   => [$row->station_a, $row->station_b],
                    'connections' => (int) $row->connections,
                ];
            }
        );
    }
}
