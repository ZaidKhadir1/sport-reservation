<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'reviews';
    protected $primaryKey = 'id_review';

    protected $fillable = [
        'rating',
        'comment',
        'user_id',
        'terrain_id',
        'booking_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function terrain()
    {
        return $this->belongsTo(Terrain::class, 'terrain_id', 'id_terrain');
    }

    public function booking()
    {
        return $this->belongsTo(Reservation::class, 'booking_id', 'id_reservation');
    }
}
