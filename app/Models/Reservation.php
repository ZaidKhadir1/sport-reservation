<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id_reservation';
    
    protected $fillable = [
        'date', 'status', 'payment_status', 'user_id', 'terrain_id', 'slot_id'
    ];
    
    protected $casts = [
        'date' => 'date',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
    public function terrain()
    {
        return $this->belongsTo(Terrain::class, 'terrain_id', 'id_terrain');
    }
    
    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class, 'slot_id', 'id_slot');
    }
    
    public function payment()
    {
        return $this->hasOne(Payment::class, 'reservation_id', 'id_reservation');
    }
}