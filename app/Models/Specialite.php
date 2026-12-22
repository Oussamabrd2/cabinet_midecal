<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Specialite extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function medecins()
    {
        return $this->hasMany(Medecin::class);
    }
}
