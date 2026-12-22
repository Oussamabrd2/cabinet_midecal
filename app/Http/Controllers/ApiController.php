<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medecin;

class ApiController extends Controller
{
    public function getMedecinsBySpecialite($specialiteId)
    {
        $medecins = Medecin::where('specialite_id', $specialiteId)
            ->select('id', 'nom', 'prenom') 
            ->get();

        return response()->json($medecins);
    }
}