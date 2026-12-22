<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Medecin; 
use App\Models\Specialite;

class MedecinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cardioId = Specialite::where('name', 'Cardiologie')->value('id');
        $pediatrieId = Specialite::where('name', 'Pediatrie')->value('id');
        $dermatoId = Specialite::where('name', 'Dermatologie')->value('id');

        Medecin::create([
            'nom' => 'Karam',        
            'prenom' => 'Leila',     
            'specialite_id' => $cardioId, 
            'email' => 'leila.k@cabinet.com',
        ]);

        Medecin::create([
            'nom' => 'Fassi',
            'prenom' => 'Youssef',
            'specialite_id' => $pediatrieId, 
            'email' => 'youssef.f@cabinet.com',
        ]);
        
        Medecin::create([
            'nom' => 'Ali',
            'prenom' => 'Amira',
            'specialite_id' => $dermatoId, 
            'email' => 'amira.a@cabinet.com',
        ]);
    }
    
}
