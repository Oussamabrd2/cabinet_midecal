<html lang="fr">

<head>
  <meta charset="utf-8" />
  <title>Page d'inscription</title>
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body>
  <div class="container">
    <div class="panel panel-primary">
      <div class="panel-heading">
        <h1>Formulaire d'inscription</h1>
      </div>
      <div class="panel-body">
        @if ($errors->any())
            <div style="color: #D63031; margin-bottom: 15px; background: #ffdddd; border: 1px solid #D63031; border-radius: 8px; padding: 10px;">
                <ul style="list-style-type: disc; padding-left: 20px; margin: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
          @endif
        <form action="/register" method="post">
          @csrf
          <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" required
              value="{{ old('nom') }}" />
          </div>

          <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required
              value="{{ old('prenom') }}" />
          </div>

          <div class="form-group">
            <label for="telephone">Téléphone</label>
            <input type="text" class="form-control" id="telephone" name="telephone" required
              value="{{ old('telephone') }}" maxlength="10" />
          </div>

          <div class="form-group">
            <label for="email">Adresse e-mail</label>
            <input type="email" class="form-control" id="email" name="email" required />
          </div>

          <div class="form-group">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required minlength="8" />
          </div>

          <div class="form-group">
            <label for="confirmer_mot_de_passe">Confirmer le mot de passe</label>
            <input type="password" class="form-control" id="confirmer_mot_de_passe" name="confirmer_mot_de_passe"
              required minlength="8" />
          </div>

          <input type="submit" class="btn btn-primary" value="S'inscrire" />

          <button type="button" class="btn btn-secondary" onclick="window.location.href='login'">Login</button>
        </form>
      </div>
    </div>
  </div>
</body>

</html>