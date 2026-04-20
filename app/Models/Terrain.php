<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Terrain extends Model
{
    protected $table = 'terrains';
    protected $primaryKey = 'id_terrain';

    protected $fillable = [
        'name',
        'city',
        'address',
        'price_per_hour',
        'image',
        'owner_id',
        'sport_id'
    ];

    // Relationship with Sport
    public function sport()
    {
        return $this->belongsTo(Sport::class, 'sport_id', 'id_sport');
    }

    // Relationship with Owner (User) - FIXED: reference 'id' not 'id_user'
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id', 'id');
    }

    // Relationship with TimeSlots
    public function timeSlots()
    {
        return $this->hasMany(TimeSlot::class, 'terrain_id', 'id_terrain');
    }

    // Relationship with Reservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'terrain_id', 'id_terrain');
    }

    // Relationship with Reviews
    public function reviews()
    {
        return $this->hasMany(Review::class, 'terrain_id', 'id_terrain');
    }
}
