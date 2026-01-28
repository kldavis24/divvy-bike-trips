<?php

namespace App\Http\Controllers;

use App\Http\Resources\TripResource;
use App\Models\Trip;
use Inertia\Response;
use Inertia\Inertia;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        return TripResource::collection(Trip::paginate(15));
    }

    /**
     * Make a list of all imported Trips available to the Vue component.
     *
     * @return Response
     */
    public function display(): Response
    {
        $trips = Trip::paginate(15);

        return Inertia::render('Trips/Index', [
            'trips' => $trips,
        ]);
    }
}
