<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un livre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5" style="max-width: 500px;">
    <div class="card shadow p-4">
        <h4 class="mb-4 text-success">Ajouter un nouveau livre</h4>
        
        <form action="action.php?action=add" method="POST">
            <div class="mb-3">
                <label class="form-label">Titre du livre</label>
                <input type="text" name="Titre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Auteur(s)</label>
                <input type="text" name="Auteurs" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Année de publication</label>
                <input type="number" name="annee_publication" class="form-control" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="dashboard.php" class="btn btn-secondary">Retour</a>
                <button type="submit" class="btn btn-success">Ajouter</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>