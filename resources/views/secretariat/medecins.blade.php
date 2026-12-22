<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secrétariat - Médecins</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { margin-top: 30px; }
        .card { margin-bottom: 20px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
        .card-header { background-color: #007bff; color: white; border-radius: 10px 10px 0 0 !important; padding: 15px; font-weight: bold; }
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
            <span class="h4 mb-0">Gestion des Médecins</span>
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
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-calendar-alt me-2"></i> Rendez-vous
                </a>
                <a href="{{ route('medecin.index') }}" class="list-group-item list-group-item-action active">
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

        <div class="row">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header bg-success">Ajouter un Nouveau Médecin</div>
                    <div class="card-body">
                        <form action="{{ route('medecin.store') }}" method="POST">
                            @csrf
                            <div class="mb-3"><label>Prénom</label><input type="text" class="form-control" name="prenom" required></div>
                            <div class="mb-3"><label>Nom</label><input type="text" class="form-control" name="nom" required></div>
                            <div class="mb-3"><label>Email</label><input type="email" class="form-control" name="email" required></div>
                            <div class="mb-3">
                                <label>Spécialité</label>
                                <select class="form-select" name="specialite_id" required>
                                    <option value="">-- Choisir --</option>
                                    @foreach($specialites as $specialite)
                                        <option value="{{ $specialite->id }}">{{ $specialite->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Ajouter</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">Liste des Médecins</div>
                    <div class="card-body">
                        @if($medecins->isEmpty())
                            <div class="alert alert-info">Aucun médecin enregistré.</div>
                        @else
                            <table class="table table-hover">
                                <thead>
                                    <tr><th>Nom Complet</th><th>Spécialité</th><th>Action</th></tr>
                                </thead>
                                <tbody>
                                    @foreach($medecins as $medecin)
                                        <tr>
                                            <td>Dr. {{ $medecin->prenom }} {{ $medecin->nom }}</td>
                                            <td>{{ $medecin->specialite->name ?? 'N/A' }}</td>
                                            <td>
                                                <form action="{{ route('medecin.delete', $medecin->id) }}" method="POST">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>