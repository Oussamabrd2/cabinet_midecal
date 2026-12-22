<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    protected $table = 'rendez_vous';

    protected $fillable = [
        'user_id',
        'patient_id',
        'medecin_id',
        'type',
        'date',
        'heure',
        'comment',       
        'statut',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); 
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id'); 
    }
    
    public function medecin()
    {
        return $this->belongsTo(Medecin::class, 'medecin_id');
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }
}
