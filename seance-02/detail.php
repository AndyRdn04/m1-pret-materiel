<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Vidéoprojecteur | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-light">
      <div class="container">
        <a class="navbar-brand" href="index.html">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <div class="navbar-nav">
            <a class="nav-link" href="liste.php">Équipements</a>
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <a href="liste.php">← Retour à la liste</a>

    <div class="card my-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <h2 class="h4">VP-001 · Vidéoprojecteur</h2>
          <span class="badge text-bg-success">Disponible</span>
        </div>
        <p>Salle B12 · acheté en 2023</p>
        <a class="btn btn-primary" href="formulaire.php">Emprunter</a>
      </div>
    </div>

    <h3 class="h5">Historique des prêts</h3>
    <ul>
      <li>Rakoto · 12/11 → 14/11</li>
      <li>Rasoa · 03/11 → 05/11</li>
    </ul>
  </main>

  <footer class="container border-top py-3 text-center text-secondary">
    <p>© 2026 ITUniversity</p>
  </footer>

</body>
</html>
