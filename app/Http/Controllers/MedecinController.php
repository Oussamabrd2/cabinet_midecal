<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Medecin;
use App\Models\Specialite;

class MedecinController extends Controller
{

    public function index()
    {
        $medecins = Medecin::with('specialite')->get();
        $specialites = Specialite::all(); 

        return view('secretariat.medecins', compact('medecins', 'specialites'));
    }

    public function indexSpecialite()
    {
        $specialites = Specialite::with('medecins')->get();
        
        return view('secretariat.specialites', compact('specialites'));
    }

    public function storeMedecin(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:medecins,email',
            'specialite_id' => 'required|exists:specialites,id',
        ]);

        Medecin::create($data);

        return redirect()->route('medecin.index')->with('success', 'Médecin ajouté avec succès.');
    }

    public function destroyMedecin($id)
    {
        $medecin = Medecin::findOrFail($id);
        $medecin->delete();

        return redirect()->route('medecin.index')->with('success', 'Médecin supprimé avec succès.');
    }

    public function storeSpecialite(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:specialites,name',
        ]);

        Specialite::create($data);

        return redirect()->route('specialite.index')->with('success', 'Spécialité ajoutée avec succès.');
    }

    public function destroySpecialite($id)
    {
        $specialite = Specialite::findOrFail($id);
        
        if ($specialite->medecins()->count() > 0) {
            return redirect()->route('specialite.index')->with('error', 'Impossible de supprimer : Des médecins sont associés.');
        }

        $specialite->delete();

        return redirect()->route('specialite.index')->with('success', 'Spécialité supprimée avec succès.');
    }
}