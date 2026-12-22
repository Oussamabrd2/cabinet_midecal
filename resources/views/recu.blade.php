<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu de Paiement - RDV #{{ $rdv->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f4f4; padding: 20px; }
        .recu-container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
        }
        .header { border-bottom: 2px solid #007bff; padding-bottom: 15px; margin-bottom: 30px; }
        .header h1 { color: #007bff; font-weight: bold; }
        .info-box { background-color: #f9f9f9; padding: 15px; border-left: 5px solid #007bff; margin-bottom: 20px; }
        .info-label { font-weight: bold; color: #555; }
        .table th, .table td { vertical-align: middle; }
        .footer { border-top: 1px solid #ddd; margin-top: 30px; padding-top: 15px; text-align: center; font-size: 0.9em; color: #777; }
        @media print {
            .no-print { display: none !important; }
            .recu-container { box-shadow: none; border: 1px solid #ccc; margin: 0; max-width: none; }
        }
    </style>
</head>
<body>

    <div class="recu-container">
        
        <div class="header">
            <h1 class="d-flex justify-content-between align-items-center">
                Reçu de Paiement
                <span class="text-secondary" style="font-size: 0.5em;">N° RDV: {{ $rdv->id }}</span>
            </h1>
            <p class="text-muted">Établi le: {{ \Carbon\Carbon::parse($rdv->paiement->date_paiement)->format('d M Y') }}</p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <h5>Informations du Cabinet:</h5>
                <div class="info-box">
                    <p class="mb-1"><span class="info-label">Cabinet:</span> Cabinet Médical </p>
                    <p class="mb-1"><span class="info-label">Adresse:</span>  Rue de la Santé, Nador</p>
                    <p class="mb-0"><span class="info-label">Tél:</span> +212 6 00 00 00 00</p>
                </div>
            </div>
            <div class="col-md-6">
                <h5>Patient:</h5>
                <div class="info-box">
                    <p class="mb-1"><span class="info-label">Nom Complet:</span> {{ $rdv->user->prenom }} {{ $rdv->user->nom }}</p>
                    <p class="mb-1"><span class="info-label">Téléphone:</span> {{ $rdv->user->telephone ?? 'Non Spécifié' }}</p>
                    <p class="mb-0"><span class="info-label">Email:</span> {{ $rdv->user->email }}</p>
                </div>
            </div>
        </div>

        <h5 class="mt-4">Détails de la Consultation</h5>
        <table class="table table-bordered">
            <thead class="bg-light">
                <tr>
                    <th>Description</th>
                    <th>Médecin</th>
                    <th>Date du RDV</th>
                    <th class="text-end">Montant Payé</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Consultation en {{ $rdv->medecin->specialite->name }}</td>
                    <td>Dr. {{ $rdv->medecin->prenom }} {{ $rdv->medecin->nom }}</td>
                    <td>{{ \Carbon\Carbon::parse($rdv->date)->format('d/m/Y') }} à {{ $rdv->heure }}</td>
                    <td class="text-end">{{ number_format($rdv->paiement->montant, 2) }} DH</td>
                </tr>
            </tbody>
            <tfoot>
                 <tr>
                    <th colspan="3" class="text-end">Mode de Paiement:</th>
                    <td class="text-end text-primary"><strong>{{ $rdv->paiement->mode_paiement }}</strong></td>
                </tr>
                <tr>
                    <th colspan="3" class="text-end">Total Payé:</th>
                    <td class="text-end text-success h5"><strong>{{ number_format($rdv->paiement->montant, 2) }} DH</strong></td>
                </tr>
            </tfoot>
        </table>

        <div class="text-center mt-5">
            <p>Ce reçu fait office de preuve de paiement pour la consultation mentionnée ci-dessus.</p>
        </div>

        <div class="footer">
            <p>Merci de votre confiance.</p>
        </div>

    </div>

    <div class="text-center no-print">
        <button class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print"></i> Imprimer le Reçu
        </button>
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

</body>
</html>