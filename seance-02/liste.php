<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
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
            <a class="nav-link active fw-bold" href="liste.html">Équipements</a>
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Équipements</h2>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>VP-001</td><td>Vidéoprojecteur</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
          </tr>
          <tr>
            <td>PC-001</td><td>Ordinateur portable</td>
            <td><span class="badge text-bg-warning">Emprunté</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
          </tr>
          <tr>
            <td>CAM-001</td><td>Caméra</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
          </tr>
          <tr>
            <td>MIC-001</td><td>Microphone sans fil</td>
            <td><span class="badge text-bg-danger">En maintenance</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <footer class="container border-top py-3 text-center text-secondary">
    <p>© 2026 ITUniversity</p>
  </footer>

</body>
</html>
