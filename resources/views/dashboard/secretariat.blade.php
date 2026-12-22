<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord - Secrétariat</title>
    <!-- Utilisation de Bootstrap 5 pour un design moderne et responsive -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 30px;
        }
        .card {
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .card-header {
            background-color: #007bff;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px;
            font-size: 1.25rem;
            font-weight: bold;
        }
        .table-responsive {
            margin-top: 15px;
        }
        .btn-action {
            margin-right: 5px;
            margin-bottom: 5px; 
        }
        /* Style pour les statuts de RDV */
        .status-badge {
            padding: .35em .65em;
            border-radius: .50rem;
            font-weight: 600;
        }
        .status-en-attente { background-color: #ffc107; color: #343a40; } /* Jaune */
        .status-confirme { background-color: #28a745; color: white; } /* Vert */
        .status-refuse { background-color: #dc3545; color: white; } /* Rouge */
        
        .tab-content {
            padding: 20px 0;
        }
        .nav-tabs .nav-link {
            color: #007bff;
            border: 1px solid transparent;
            border-top-left-radius: .5rem;
            border-top-right-radius: .5rem;
            margin-right: 2px;
        }
        .nav-tabs .nav-link.active {
            color: white;
            background-color: #007bff;
            border-color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="mb-4 text-center text-primary">Tableau de Bord Secrétariat</h1>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="h5">Bienvenue, {{ Auth::user()->prenom }} {{ Auth::user()->nom }}</p>
        <a href="{{ route('logout') }}" class="btn btn-outline-danger">Déconnexion</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Navigation par Onglets -->
    <ul class="nav nav-tabs" id="secretariatTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="rdv-tab" data-bs-toggle="tab" data-bs-target="#rdv" type="button" role="tab" aria-controls="rdv" aria-selected="true">
                <i class="fas fa-calendar-alt"></i> Rendez-vous
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="medecins-tab" data-bs-toggle="tab" data-bs-target="#medecins" type="button" role="tab" aria-controls="medecins" aria-selected="false">
                <i class="fas fa-user-md"></i> Gestion des Médecins
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="specialites-tab" data-bs-toggle="tab" data-bs-target="#specialites" type="button" role="tab" aria-controls="specialites" aria-selected="false">
                <i class="fas fa-notes-medical"></i> Gestion des Spécialités
            </button>
        </li>
    </ul>

    <!-- Contenu des Onglets -->
    <div class="tab-content" id="secretariatTabsContent">
        
        <!-- Onglet 1: Gestion des Rendez-vous -->
        <div class="tab-pane fade show active" id="rdv" role="tabpanel" aria-labelledby="rdv-tab">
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
                                        <th>ID</th>
                                        <th>Patient</th>
                                        <th>Téléphone</th>
                                        <th>Médecin</th>
                                        <th>Spécialité</th>
                                        <th>Date & Heure</th>
                                        <th>Commentaire</th>
                                        <th>Statut</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rendezvous as $rdv)
                                        <tr>
                                            <td>{{ $rdv->id }}</td>
                                            <td>{{ $rdv->user->prenom }} {{ $rdv->user->nom }}</td>
                                            <td>{{ $rdv->user->telephone }}</td>
                                            <td>Dr. {{ $rdv->medecin->prenom }} {{ $rdv->medecin->nom }}</td>
                                            <td>{{ $rdv->medecin->specialite->name ?? 'N/A' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($rdv->date)->format('d/m/Y') }} à {{ $rdv->heure }}</td>
                                            <td>{{ $rdv->comment ?? 'Aucun' }}</td>
                                            <td>
                                                <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $rdv->statut)) }}">
                                                    {{ $rdv->statut }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                @if($rdv->statut == 'En attente')
                                                    <!-- Bouton Confirmer -->
                                                    <form action="{{ route('rdv.accept', $rdv->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success btn-sm btn-action" title="Confirmer">
                                                            <i class="fas fa-check"></i> Confirmer
                                                        </button>
                                                    </form>

                                                    <!-- Bouton Refuser -->
                                                    <form action="{{ route('rdv.refuse', $rdv->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-warning btn-sm btn-action" title="Refuser"
                                                            onclick="return confirm('Êtes-vous sûr de vouloir refuser ce rendez-vous ?')">
                                                            <i class="fas fa-times"></i> Refuser
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-muted">Finalisé</span>
                                                @endif

                                                <!-- Bouton Supprimer -->
                                                <form action="{{ route('rdv.delete', $rdv->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm btn-action" title="Supprimer"
                                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce rendez-vous ?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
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

        <!-- Onglet 2: Gestion des Médecins -->
        <div class="tab-pane fade" id="medecins" role="tabpanel" aria-labelledby="medecins-tab">
            <div class="row">
                <!-- Formulaire d'ajout de Médecin -->
                <div class="col-md-5">
                    <div class="card">
                        <div class="card-header bg-success">Ajouter un Nouveau Médecin</div>
                        <div class="card-body">
                            <form action="{{ route('medecin.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="prenom" class="form-label">Prénom</label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" required>
                                </div>
                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom</label>
                                    <input type="text" class="form-control" id="nom" name="nom" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="specialite_id" class="form-label">Spécialité</label>
                                    <select class="form-select" id="specialite_id" name="specialite_id" required>
                                        <option value="">-- Choisir une Spécialité --</option>
                                        @foreach($specialites as $specialite)
                                            <option value="{{ $specialite->id }}">{{ $specialite->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-success w-100">Ajouter Médecin</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Liste des Médecins -->
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-header">Liste des Médecins Enregistrés</div>
                        <div class="card-body">
                            @if($medecins->isEmpty())
                                <div class="alert alert-info">Aucun médecin n'est encore enregistré.</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nom Complet</th>
                                                <th>Email</th>
                                                <th>Spécialité</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($medecins as $medecin)
                                                <tr>
                                                    <td>{{ $medecin->id }}</td>
                                                    <td>Dr. {{ $medecin->prenom }} {{ $medecin->nom }}</td>
                                                    <td>{{ $medecin->email }}</td>
                                                    <td>{{ $medecin->specialite->name ?? 'N/A' }}</td>
                                                    <td class="text-center">
                                                        <form action="{{ route('medecin.delete', $medecin->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm"
                                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer le médecin Dr. {{ $medecin->nom }}?')">
                                                                <i class="fas fa-trash"></i> Supprimer
                                                            </button>
                                                        </form>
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
            </div>
        </div>

        <!-- Onglet 3: Gestion des Spécialités -->
        <div class="tab-pane fade" id="specialites" role="tabpanel" aria-labelledby="specialites-tab">
            <div class="row">
                <!-- Formulaire d'ajout de Spécialité -->
                <div class="col-md-5">
                    <div class="card">
                        <div class="card-header bg-primary">Ajouter une Nouvelle Spécialité</div>
                        <div class="card-body">
                            <form action="{{ route('specialite.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom de la Spécialité</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Ajouter Spécialité</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Liste des Spécialités -->
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-header">Liste des Spécialités Enregistrées</div>
                        <div class="card-body">
                            @if($specialites->isEmpty())
                                <div class="alert alert-info">Aucune spécialité n'est encore enregistrée.</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nom</th>
                                                <th>Nombre de Médecins</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($specialites as $specialite)
                                                <tr>
                                                    <td>{{ $specialite->id }}</td>
                                                    <td>{{ $specialite->name }}</td>
                                                    <td>{{ $specialite->medecins->count() }}</td>
                                                    <td class="text-center">
                                                        <form action="{{ route('specialite.delete', $specialite->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm"
                                                                @if($specialite->medecins->count() > 0) disabled title="Supprimez d'abord les médecins associés" @endif
                                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer la spécialité {{ $specialite->name }}?')">
                                                                <i class="fas fa-trash"></i> Supprimer
                                                            </button>
                                                        </form>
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
            </div>
        </div>

    </div>

</div>

<!-- Script Bootstrap JS (Nécessaire pour le fonctionnement des tabs) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>