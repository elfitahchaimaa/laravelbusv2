<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    protected $fillable = [
        'segment_id',
        'route_id',
        'jour_depart',
        'heure_depart',
        'heure_arrivee'
    ];

    public function segment()
    {
        return $this->belongsTo(Segment::class);
    }

    public function route()
    {
        return $this->belongsTo(Route::class);
    }
}