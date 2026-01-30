<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Segment extends Model
{
    protected $fillable = [
        'bus_id',
        'tarif',
        'duree_estimee',
        'distance_km'
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function programme()
    {
        return $this->hasMany(Programme::class);
    }

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function etapes()
    {
        return $this->hasMany(Etape::class);
    }
}