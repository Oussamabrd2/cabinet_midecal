<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RendezVous;
use App\Models\User;
use App\Models\Medecin;
use App\Models\Specialite;
use App\Models\Paiement;

class RendezVousController extends Controller
{
    public function index()
    {
        $rendezvous = RendezVous::where('user_id', Auth::id())->with('medecin.specialite')->get();

        return view('dashboard.user', compact('rendezvous'));
    }


    public function create()
    {
        $specialites = Specialite::all();
        return view('rendezvous.create', compact('specialites'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'heure' => 'required|date_format:H:00',
            'specialite_id' => 'required|integer|exists:specialites,id',
            'medecin_id' => 'required|integer|exists:medecins,id', 
            'comment' => 'nullable|string',
        ]);

        $heure = \Carbon\Carbon::createFromFormat('H:i', $request->heure);
        if ($heure->hour < 9 || $heure->hour > 17 || $heure->minute !== 0) {
            return back()->withInput()->withErrors(['heure' => 'horaire doit être compris entre 9h00 et 17h00 et ne doit pas dépasser une heure entière.']);
        }

        $data['user_id'] = Auth::id();
        $data['patient_id'] = Auth::id();

        $data['statut'] = 'en_attente';

        RendezVous::create($data);

        return redirect()->route('user.dashboard')
            ->with('success', 'Rendez-vous réservé avec succès !');
    }

    public function getMedecinsBySpecialite($specialiteId)
    {
        $medecins = Medecin::where('specialite_id', $specialiteId)
            ->select('id', 'nom', 'prenom')
            ->get();

        return response()->json($medecins);
    }

    public function secretariatIndex()
    {
        $rendezvous = RendezVous::with('user', 'medecin')->orderBy('date', 'asc')->get();
        $medecins = Medecin::with('specialite')->get();
        $specialites = Specialite::all();

        return view('secretariat.dashboard', compact('rendezvous', 'medecins', 'specialites'));
    }

    public function acceptRdv($id)
    {
        $rdv = RendezVous::findOrFail($id);

        if (Auth::user()->role !== 'secretaire') {
            abort(403, 'Accès refusé');
        }

        $rdv->statut = 'confirme';
        $rdv->save();

        return redirect()->route('dashboard')->with('success', 'Rendez-vous confirmé avec succès !');
    }

    public function refuseRdv($id)
    {
        $rdv = RendezVous::findOrFail($id);

        if (Auth::user()->role !== 'secretaire') {
            abort(403, 'Accès refusé');
        }

        $rdv->statut = 'refuse';
        $rdv->save();

        return redirect()->route('dashboard')->with('success', 'Rendez-vous refusé avec succès !');
    }

    public function storePaiement(Request $request, RendezVous $rdv)
    {
        $data = $request->validate([
            'montant' => 'required|numeric|min:0.01',
            'mode_paiement' => 'required|string|max:50',
            'date_paiement' => 'required|date',
        ]);

        if ($rdv->paiement) {
            return back()->with('error', 'Ce rendez-vous a déjà été payé.');
        }

        $rdv->paiement()->create([
            'montant' => $data['montant'],
            'mode_paiement' => $data['mode_paiement'],
            'date_paiement' => $data['date_paiement'],
        ]);
        return redirect()->route('dashboard')
            ->with('success', 'Paiement de la consultation enregistré avec succès !');
    }

    public function showRecu(RendezVous $rdv)
    {
        $rdv->load(['paiement', 'user', 'medecin.specialite']);
        $isOwner = Auth::id() == $rdv->user_id;

        $isSecretaire = Auth::user() && (Auth::user()->role === 'secretaire');

        if (!Auth::check() || (!$isOwner && !$isSecretaire)) {
            abort(403, 'Accès refusé. Vous ne disposez pas des autorisations nécessaires pour accéder à cette page.');
        }
        if (!$rdv->paiement) {
            return back()->with('error', 'Le paiement de ce rendez-vous n\'a pas encore été enregistré.');
        }
        return view('recu', compact('rdv'));
    }

    public function destroy($id)
    {
        $rdv = RendezVous::findOrFail($id);

        if (Auth::user()->role != 'secretaire' && $rdv->user_id != Auth::id()) {
            abort(403, 'Vous êtes pas autorisé');
        }

        $rdv->delete();

        return back()->with('success', 'Rendez-vous supprimé avec succès !');
    }
}