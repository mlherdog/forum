<?php
include("connexion.php");
session_start();

if (!isset($_SESSION['user_type']) || ($_SESSION['user_type'] != 0 && $_SESSION['user_type'] != 1)) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['idArt']) && isset($_GET['idRub'])) {
    $idArt = (int)$_GET['idArt'];
    $idRub = (int)$_GET['idRub'];

    // Supprimer d'abord les commentaires liés
    $cnn->prepare("DELETE FROM reponse WHERE idArt = :id")->execute([':id' => $idArt]);
    // Puis l'article
    $cnn->prepare("DELETE FROM article WHERE idArt = :id")->execute([':id' => $idArt]);

    header("Location: rubrique.php?idRub=$idRub");
    exit;
} else {
    echo "Article non spécifié.";
}
?>
