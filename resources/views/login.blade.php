<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <title>Connexion</title>
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
  <div class="panel">
    <div class="panel-heading">
      <h2>Connexion au Compte</h2>
    </div>
    <div class="panel-body">
      @if (session('error'))
        <div style="color: #D63031; text-align: center; margin-bottom: 15px; font-weight: 600;">
          {{ session('error') }}
        </div>
      @endif
      <form action="/login" method="POST">
        @csrf
        <div class="form-group">
          <label for="email">Adresse e-mail</label>
          <input type="email" class="form-control" id="email" name="email" required />
        </div>

        <div class="form-group">
          <label for="mot_de_passe">Mot de passe</label>
          <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required />
        </div>

        <input type="submit" name="login_submit" class="btn btn-primary" value="Se Connecter" />
      </form>

      <div class="register-link">
        <p>
          Pas encore de compte ?
          <a href="register">S'inscrire</a>
        </p>
      </div>
    </div>
  </div>
</body>

</html>