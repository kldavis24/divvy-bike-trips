<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'start_time',
        'end_time',
        'bike_id',
        'duration',
        'from_station_id',
        'from_station_name',
        'to_station_id',
        'to_station_name',
        'user_type',
        'gender',
        'birth_year',
    ];

    /**
     * Return the Station the instantiated Trip arrives at.
     *
     * @return BelongsTo
     */
    public function toStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'to_station_id');
    }

    /**
     * Return the Station the instantiated Trip departs from.
     *
     * @return BelongsTo
     */
    public function fromStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'from_station_id');
    }
}
