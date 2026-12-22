<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Paiement extends Model
{
    use HasFactory;
    protected $fillable = [
        'rendez_vous_id', 
        'montant',       
        'mode_paiement',
        'date_paiement',
    ];
}
