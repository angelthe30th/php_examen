<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$stmt = $pdo->query("SELECT * FROM livres");
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Livres</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liste des Livres</h2>
        <div>
            <span class="me-3">Bienvenue, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong></span>
            <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </div>

    <div class="mb-3 text-end">
        <a href="ajouter.php" class="btn btn-success">+ Ajouter un livre</a>
    </div>

    <div class="card shadow">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Titre</th>
                    <th>Auteur(s)</th>
                    <th>Année</th>
                    <th>Statut</th>
                    <th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($livres)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Aucun livre dans la bibliothèque.</td>
                    </tr>
                <?php endif; ?>
                
                <?php foreach ($livres as $livre): ?>
                    <tr class="align-middle">
                        <td><?= htmlspecialchars($livre['Titre']) ?></td>
                        <td><?= htmlspecialchars($livre['Auteurs']) ?></td>
                        <td><?= htmlspecialchars($livre['annee_publication']) ?></td>
                        <td>
                            <?php if ($livre['Disponibilite'] == 1): ?>
                                <span class="badge bg-success">Disponible</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Emprunté</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end px-4">
                            <a href="action.php?action=toggle&id=<?= $livre['IdLivre'] ?>" class="btn btn-sm btn-outline-primary me-2">
                                Changer statut
                            </a>
                            <a href="action.php?action=delete&id=<?= $livre['IdLivre'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce livre ?');">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>