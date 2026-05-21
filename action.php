<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = $_POST['Titre'];
            $auteurs = $_POST['Auteurs'];
            $annee = $_POST['annee_publication'];

            if (!empty($titre) && !empty($auteurs) && !empty($annee)) {
                $stmt = $pdo->prepare("INSERT INTO livres (Titre, Auteurs, annee_publication, Disponibilite) VALUES (:titre, :auteurs, :annee, 1)");
                $stmt->execute([
                    'titre' => $titre,
                    'auteurs' => $auteurs,
                    'annee' => $annee
                ]);
            }
        }
        break;

    case 'toggle':
        if ($id) {
            $stmt = $pdo->prepare("SELECT Disponibilite FROM livres WHERE IdLivre = :id");
            $stmt->execute(['id' => $id]);
            $livre = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($livre) {
                $nouveauStatut = ($livre['Disponibilite'] == 1) ? 0 : 1;

                $update = $pdo->prepare("UPDATE livres SET Disponibilite = :statut WHERE IdLivre = :id");
                $update->execute([
                    'statut' => $nouveauStatut,
                    'id' => $id
                ]);
            }
        }
        break;

    case 'delete':
        if ($id) {
            $stmt = $pdo->prepare("DELETE FROM livres WHERE IdLivre = :id");
            $stmt->execute(['id' => $id]);
        }
        break;
}

header('Location: dashboard.php');
exit();
?>