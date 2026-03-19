<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sport extends Model
{
    protected $table = 'sports';
    protected $primaryKey = 'id_sport';
    
    protected $fillable = ['name'];
    
    // Relationship with Terrains
    public function terrains()
    {
        return $this->hasMany(Terrain::class, 'sport_id', 'id_sport');
    }
}