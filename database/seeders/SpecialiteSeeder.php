<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Specialite;


class SpecialiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Specialite::create(['name' => 'Cardiologie']);
        Specialite::create(['name' => 'Pediatrie']);  
        Specialite::create(['name' => 'Dermatologie']);
        Specialite::create(['name' => 'Ophtalmologie']);
        Specialite::create(['name' => 'Generaliste']);
    }
}
