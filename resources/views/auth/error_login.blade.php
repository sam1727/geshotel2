<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Erreur de Connexion</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <div class="text-center">
    <h1 class="display-4 text-danger">Erreur de connexion</h1>
    <p class="lead">Email ou mot de passe incorrect.</p>
    <a href="{{ route('user.index') }}" class="btn btn-primary">Retour à la page de connexion</a>
  </div>
</body>
</html>
