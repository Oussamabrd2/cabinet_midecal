<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secrétariat - Rendez-vous</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { margin-top: 30px; }
        .card { margin-bottom: 20px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
        .card-header { background-color: #007bff; color: white; border-radius: 10px 10px 0 0 !important; padding: 15px; font-weight: bold; }
        .status-badge { padding: .35em .65em; border-radius: .50rem; font-weight: 600; }
        .status-en-attente { background-color: #ffc107; color: #343a40; }
        .status-confirme { background-color: #28a745; color: white; }
        .status-refuse { background-color: #dc3545; color: white; }
        .navbar-custom { background-color: #007bff; color: white; padding: 10px 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .menu-btn { background: none; border: none; color: white; font-size: 1.5rem; margin-right: 15px; cursor: pointer; }
        .offcanvas-header { background-color: #007bff; color: white; }
    </style>
</head>
<body>

    <nav class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <button class="menu-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i class="fas fa-bars"></i>
            </button>
            <span class="h4 mb-0">Accueil (RDV)</span>
        </div>
        <div class="d-flex align-items-center">
            <span class="me-3 d-none d-md-block">Bienvenue, {{ Auth::user()->prenom }} {{ Auth::user()->nom }}</span>
            <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm">Déconnexion</a>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Menu Secrétariat</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <div class="list-group list-group-flush">
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action active">
                    <i class="fas fa-calendar-alt me-2"></i> Rendez-vous
                </a>
                <a href="{{ route('medecin.index') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-md me-2"></i> Gestion des Médecins
                </a>
                <a href="{{ route('specialite.index') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-notes-medical me-2"></i> Gestion des Spécialités
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }} <button class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }} <button class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <div class="card">
            <div class="card-header">Liste des Rendez-vous</div>
            <div class="card-body">
                @if($rendezvous->isEmpty())
                    <div class="alert alert-info">Aucun rendez-vous n'est actuellement enregistré.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Téléphone</th>
                                    <th>Médecin</th>
                                    <th>Date & Heure</th>
                                    <th>Statut</th>
                                    <th>Montant Payé</th> 
                                    <th>Paiement</th> 
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rendezvous as $rdv)
                                    <tr>
                                        <td>{{ $rdv->user->prenom }} {{ $rdv->user->nom }}</td>
                                        <td>{{ $rdv->user->telephone }}</td>
                                        <td>Dr. {{ $rdv->medecin->prenom }} {{ $rdv->medecin->nom }}</td>
                                        <td>{{ \Carbon\Carbon::parse($rdv->date)->format('d/m/Y') }} à {{ $rdv->heure }}</td>
                                        <td>
                                            <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $rdv->statut)) }}">
                                                {{ $rdv->statut }}
                                            </span>
                                        </td>
                                        
                                        <td>
                                            @if($rdv->paiement)
                                                <span class="badge bg-success">{{ number_format($rdv->paiement->montant, 2) }} DH</span>
                                            @else
                                                <span class="badge bg-danger">Non Payé</span>
                                            @endif
                                        </td>

                                        <td>
                                            @php $statutClean = trim(strtolower($rdv->statut)); @endphp
                                            @if(!$rdv->paiement && ($statutClean == 'confirme'))
                                                <button type="button" class="btn btn-info btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#paiementModal-{{ $rdv->id }}"
                                                    title="Enregistrer Paiement">
                                                    <i class="fas fa-money-bill-wave"></i> Payer
                                                </button>
                                            @elseif($rdv->paiement)
                                                <span class="text-success small">Payé</span>
                                            @else
                                                <span class="text-muted small">N/A</span>
                                            @endif
                                        </td>
                                        
                                        <td class="text-center">
                                            <small class="d-none">Debug: "{{ $rdv->statut }}"</small>

                                                @php
                                                    $statutClean = trim(strtolower(str_replace(' ', '_', $rdv->statut)));
                                                @endphp
                                                @if($statutClean == 'en_attente')
                                                <form action="{{ route('rdv.accept', $rdv->id) }}" method="POST" class="d-inline"> @csrf <button class="btn btn-success btn-sm"><i class="fas fa-check"></i></button></form>
                                                <form action="{{ route('rdv.refuse', $rdv->id) }}" method="POST" class="d-inline"> @csrf <button class="btn btn-warning btn-sm" onclick="return confirm('Refuser ?')"><i class="fas fa-times"></i></button></form>
                                            @else
                                                <span class="text-muted small">Clôturé</span>
                                            @endif
                                            <form action="{{ route('rdv.delete', $rdv->id) }}" method="POST" class="d-inline"> @csrf @method('DELETE') <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')"><i class="fas fa-trash"></i></button></form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
   @foreach($rendezvous as $rdv)
        @php $statutClean = trim(strtolower($rdv->statut)); @endphp
        @if(!$rdv->paiement && ($statutClean == 'confirme'))
            <div class="modal fade" id="paiementModal-{{ $rdv->id }}" tabindex="-1" aria-labelledby="paiementModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="paiementModalLabel">Enregistrer Paiement pour RDV #{{ $rdv->id }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <form action="{{ route('paiement.store', $rdv->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                      <p><strong>Patient:</strong> {{ $rdv->user->prenom }} {{ $rdv->user->nom }}</p>
                      <p><strong>Médecin:</strong> Dr. {{ $rdv->medecin->nom }}</p>
                      <hr>
                      
                      <div class="mb-3">
                        <label for="montant-{{ $rdv->id }}" class="form-label">Montant (DH)</label>
                        <input type="number" step="0.01" min="0.01" class="form-control" id="montant-{{ $rdv->id }}" name="montant" required value="0.00">
                      </div>
                      
                      <div class="mb-3">
                        <label for="mode_paiement-{{ $rdv->id }}" class="form-label">Mode de Paiement</label>
                        <select class="form-select" id="mode_paiement-{{ $rdv->id }}" name="mode_paiement" required>
                            <option value="Espèces">Espèces</option>
                            <option value="Carte Bancaire">Carte Bancaire</option>
                            <option value="Chèque">Chèque</option>
                        </select>
                      </div>

                      <div class="mb-3">
                        <label for="date_paiement-{{ $rdv->id }}" class="form-label">Date du Paiement</label>
                        <input type="date" class="form-control" id="date_paiement-{{ $rdv->id }}" name="date_paiement" required value="{{ now()->format('Y-m-d') }}">
                      </div>
                      
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                      <button type="submit" class="btn btn-info">Enregistrement du paiement</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
        @endif
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>