<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gare extends Model
{
    protected $fillable = ['ville_id', 'nom', 'adresse'];

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    public function etapes()
    {
        return $this->hasMany(Etape::class);
    }
}
