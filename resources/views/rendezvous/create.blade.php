<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Prendre un nouveau Rendez-vous</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #007bff;
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            font-weight: bold;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                <h3 class="mb-0">Prendre un nouveau Rendez-vous</h3>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('rdv.store') }}" method="POST">
                    @csrf

                    <div class="mb-3 form-group">
                        <label for="specialite_id" class="form-label">Spécialité:</label>
                        <select class="form-select form-control" id="specialite_id" name="specialite_id" required>
                            <option value="">-- Choisir une spécialité --</option>
                            @if(isset($specialites))
                                @foreach($specialites as $specialite)
                                    <option value="{{ $specialite->id }}" {{ old('specialite_id') == $specialite->id ? 'selected' : '' }}>
                                        {{ $specialite->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="mb-3 form-group">
                        <label for="medecin_id" class="form-label">Médecin:</label>
                        <select class="form-select form-control" id="medecin_id" name="medecin_id" required disabled>
                            <option value="">-- Veuillez choisir une spécialité d'abord --</option>
                        </select>
                    </div>

                    <div class="mb-3 form-group">
                        <label for="date" class="form-label">Date:</label>
                        <input type="date" class="form-control" id="date" name="date" required
                            min="{{ now()->format('Y-m-d') }}" value="{{ old('date') }}" />
                    </div>

                    <div class="mb-3 form-group">
                        <label for="heure" class="form-label">Heure:</label>
                        <input type="time" name="heure" id="heure" class="form-control" requiredmin="09:00" max="17:00"
                            step="3600" value="{{ old('heure') }}">
                    </div>

                    <div class="mb-3 form-group">
                        <label for="comment" class="form-label">Commentaire / Symptômes:</label>
                        <textarea class="form-control" id="comment" name="comment" rows="4"
                            placeholder="Décrivez brièvement la raison du rendez-vous...">{{ old('comment') }}</textarea>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Confirmer la réservation</button>
                        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Retour au tableau de bord</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        const specialiteSelect = document.getElementById('specialite_id');
        const medecinSelect = document.getElementById('medecin_id');

        specialiteSelect.addEventListener('change', function () {
            const specialiteId = this.value;
            medecinSelect.innerHTML = '<option value="">... Chargement en cours</option>';
            medecinSelect.disabled = true;

            if (specialiteId) {
                const url = `/api/medecins/${specialiteId}`;

                fetch(url)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Échec de la récupération des données: ' + response.statusText);
                        }
                        return response.json();
                    })
                    .then(medecins => {
                        medecinSelect.innerHTML = '<option value="">-- Choisir un médecin --</option>';
                        if (medecins.length > 0) {
                            medecins.forEach(medecin => {
                                const option = document.createElement('option');
                                option.value = medecin.id;
                                option.textContent = `Dr. ${medecin.prenom} ${medecin.nom}`;
                                medecinSelect.appendChild(option);
                            });
                            medecinSelect.disabled = false;
                        } else {
                            medecinSelect.innerHTML = '<option value="">Aucun médecin disponible pour cette spécialité actuellement</option>';
                        }
                    })
                    .catch(error => {
                        console.error('Erreur lors de la récupération des médecins:', error);
                        medecinSelect.innerHTML = '<option value="">Échec du chargement. Veuillez réessayer.</option>';
                    });
            } else {
                medecinSelect.innerHTML = '<option value="">-- Veuillez choisir une spécialité d\'abord --</option>';
            }
        });
        document.addEventListener('DOMContentLoaded', () => {
            if (specialiteSelect.value) {
                const event = new Event('change');
                specialiteSelect.dispatchEvent(event);
            }
        });
    </script>
</body>

</html>