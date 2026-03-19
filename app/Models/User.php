<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Cashier\Billable; // Add this
use Illuminate\Notifications\Notifiable; // Add this import

class User extends Authenticatable
{
    use Notifiable,Billable; // Add this trait
    
    protected $table = 'users';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'name', 'email', 'password', 'phone', 'role'
    ];
    
    protected $hidden = [
        'password', 'remember_token',
    ];
    
    // Relationships
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'user_id', 'id');
    }
    
    public function reviews()
    {
        return $this->hasMany(Review::class, 'user_id', 'id');
    }
    
    public function ownedTerrains()
    {
        return $this->hasMany(Terrain::class, 'owner_id', 'id');
    }
    
    public function payments()
    {
        return $this->hasMany(Payment::class, 'user_id', 'id');
    }
}