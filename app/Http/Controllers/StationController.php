<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Services\Stations\StationService;
use App\Http\Resources\StationResource;
use App\Models\Station;
use Inertia\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StationController extends Controller
{
    public function __construct(protected StationService $service)
    {
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        return StationResource::collection(Station::paginate(25));
    }

    /**
     * Make a list of all imported Stations available to the Vue component.
     *
     * @return Response
     */
    public function display(): Response
    {
        $stations = Station::paginate(25);

        return Inertia::render('Stations/Index', [
            'stations' => $stations,
        ]);
    }

    /**
     * Fetch most departed Station.
     *
     * @return Response
     */
    public function mostDeparted(): Response
    {
        $stations = $this->service->getMostDeparted();

        return Inertia::render('Stations/MostDeparted', [
            'stations' => $stations,
        ]);
    }

    /**
     * Fetch most arrived at Station.
     *
     * @return Response
     */
    public function mostArrived(): Response
    {
        $stations = $this->service->getMostArrived();

        return Inertia::render('Stations/MostArrived', [
            'stations' => $stations,
        ]);
    }

    /**
     * Fetch most departed Stations to another station
     * available to the Vue component.
     *
     * @return Response
     */
    public function mostDeparturesToOtherStation(): Response
    {
        $stations = $this->service->getMostDeparturesToOtherStation();

        return Inertia::render('Stations/MostDeparturesToOther', [
            'stations' => $stations,
        ]);
    }

    /**
     * Fetch the two Stations which are the busiest between each
     * other, with the most rides between each other, in any direction.
     *
     * @return Response
     */
    public function mostConnected(): Response
    {
        $stationData = $this->service->getMostConnected();

        $stations = $stationData->stations();

        return Inertia::render('Stations/MostConnected', [
            'stationA' => Station::find($stations->first()),
            'stationB' => Station::find($stations->last()),
            'connections' => $stationData->connections(),
        ]);
    }
}
