<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id_reservation';

    protected $fillable = [
        'date',
        'status',
        'payment_status',
        'user_id',
        'terrain_id',
        'slot_id'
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
    public function review()
    {
        return $this->hasOne(Review::class, 'booking_id', 'id_reservation');
    }

    public function canReview()
    {
        // Can review if:
        // 1. Status is confirmed
        // 2. Date is in the past (completed)
        // 3. No review already exists
        return $this->status === 'confirmed'
            && $this->date < now()
            && !$this->review;
    }
}
