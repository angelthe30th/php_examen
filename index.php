<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit();
}

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_user = $_POST['NomUser'];
    $mot_de_passe = $_POST['mdp'];

    if (!empty($nom_user) && !empty($mot_de_passe)) {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE NomUser = :nom");
        $stmt->execute(['nom' => $nom_user]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['mdp'] === $mot_de_passe) {
            $_SESSION['user'] = $user['NomUser'];
            header('Location: dasboard.php');
            exit();
        } else {
            $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width: 24rem;">
        <h3 class="text-center mb-4">Connexion Bibliothèque</h3>
        
        <?php if ($erreur): ?>
            <div class="alert alert-danger"><?= $erreur ?></div>
        <?php endif; ?>

        <form action="index.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Nom d'utilisateur</label>
                <input type="text" name="NomUser" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="mdp" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
        </form>
    </div>
</div>
</body>
</html>