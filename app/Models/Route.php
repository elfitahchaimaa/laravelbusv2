<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = ['nom', 'description'];

    public function programmes()
    {
        return $this->hasMany(Programme::class);
    }

    public function etapes()
    {
        return $this->hasMany(Etape::class);
    }
}