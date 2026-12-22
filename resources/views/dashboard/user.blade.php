<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 50px;
        }

        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .status-badge {
            font-size: 0.85em;
            padding: 0.5em 0.8em;
            border-radius: 0.5rem;
        }

        /* Table-like layout */
        .table-header {
            background-color: #f1f1f1;
            padding: 10px;
            font-weight: bold;
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            border-radius: 0.5rem;
        }

        .table-row {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
        }

        .table-row:last-child {
            border-bottom: none;
        }

        .table-card {
            padding: 0;
            overflow: hidden;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">Mes Rendez-vous</h2>
            <div>
                <a href="{{ route('rdv.create') }}" class="btn btn-success me-2">Nouveau Rendez-vous</a>
                <a href="{{ url('/logout') }}" class="btn btn-danger">Déconnexion</a>
            </div>
        </div>

        @if($rendezvous->isEmpty())
            <div class="alert alert-info text-center" role="alert">
                Vous n'avez aucun rendez-vous programmé pour le moment.
            </div>
        @else
            <div class="card table-card">
                <div class="table-header">
                    <div>Médecin</div>
                    <div>Spécialité</div>
                    <div>Date</div>
                    <div>Heure</div>
                    <div>Statut</div>
                    <div>Paiement</div>
                    <div>Actions</div>
                </div>
                @foreach($rendezvous as $rdv)
                    <div class="table-row">
                        <div>Dr. {{ $rdv->medecin->prenom }} {{ $rdv->medecin->nom }}</div>
                        <div>{{ $rdv->medecin->specialite->name }}</div>
                        <div>{{ \Carbon\Carbon::parse($rdv->date)->format('d/m/Y') }}</div>
                        <div class="mb-2">{{ \Carbon\Carbon::parse($rdv->heure)->format('H:i') }}</div>
                        <div>
                            @php
                                $badgeClass = match (strtolower($rdv->statut)) {
                                    'confirme' => 'bg-success text-white',
                                    'annule', 'refuse' => 'bg-danger text-white',
                                    default => 'bg-warning text-dark',
                                };
                            @endphp
                            <span class="status-badge {{ $badgeClass }}">
                                {{ ucfirst(str_replace('_', ' ', $rdv->statut)) }}
                            </span>
                        </div>
                        <div>
                            @if(strtolower($rdv->statut) == 'confirme' && $rdv->paiement)
                                <a href="{{ route('paiement.recu', $rdv->id) }}" target="_blank"
                                    class="btn btn-info btn-sm">Afficher Reçu</a>
                            @elseif(strtolower($rdv->statut) == 'confirme' && !$rdv->paiement)
                                <span class="text-danger small">Non Payé</span>
                            @else
                                <span class="text-muted small">N/A</span>
                            @endif
                        </div>
                        <div>
                            <form action="{{ route('rdv.delete', $rdv->id) }}" method="POST"
                                onsubmit="return confirm('Êtes-vous sûr ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" @if($rdv->statut == 'annule') disabled
                                @endif>Supprimer</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>