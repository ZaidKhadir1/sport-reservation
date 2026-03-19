<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $table = 'time_slots';
    protected $primaryKey = 'id_slot';

    protected $fillable = [
        'start_time',
        'end_time',
        'terrain_id'
    ];

    protected $casts = [
        'start_time' => 'string',
        'end_time' => 'string',
    ];

    public function terrain()
    {
        return $this->belongsTo(Terrain::class, 'terrain_id', 'id_terrain');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'slot_id', 'id_slot');
    }
}
