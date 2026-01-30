<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'client_id',
        'segment_id',
        'date_reservation',
        'statut',
        'siege_numero'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function segment()
    {
        return $this->belongsTo(Segment::class);
    }
}
