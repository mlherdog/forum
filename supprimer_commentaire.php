<?php
include("connexion.php");
session_start();

if (!isset($_SESSION['user_type']) || ($_SESSION['user_type'] != 0 && $_SESSION['user_type'] != 1)) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['idRep']) && isset($_GET['idArt'])) {
    $idRep = (int)$_GET['idRep'];
    $idArt = (int)$_GET['idArt'];

    $cnn->prepare("DELETE FROM reponse WHERE idRep = :id")->execute([':id' => $idRep]);
    header("Location: article.php?idArt=$idArt");
    exit;
} else {
    echo "Commentaire non spécifié.";
}
?>
