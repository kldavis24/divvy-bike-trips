<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'bike_id' => $this->bike_id,
            'duration' => $this->duration,
            'from_station_id' => $this->from_station_id,
            'from_station_name' => $this->from_station_name,
            'to_station_id' => $this->to_station_id,
            'to_station_name' => $this->to_station_name,
            'user_type' => $this->user_type,
            'gender' => $this->gender,
            'birth_year' => $this->birth_year,
        ];
    }
}
