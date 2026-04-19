<?php
include("entete.php");
include("connexion.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ConnexionMembre.php");
    exit;
}

if (!isset($_GET['idRub']) || !is_numeric($_GET['idRub'])) {
    echo "<p>Rubrique invalide.</p>";
    include("footer.php");
    exit;
}

$idRub = (int)$_GET['idRub'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);

    if (empty($titre) || empty($contenu)) {
        $message = "Tous les champs sont obligatoires.";
    } else {
        $req = $cnn->prepare("INSERT INTO article(titreArt, contenuArt, idMemb, idRub) VALUES(:titre, :contenu, :idMemb, :idRub)");
        $req->bindParam(':titre', $titre);
        $req->bindParam(':contenu', $contenu);
        $req->bindParam(':idMemb', $_SESSION['user_id']);
        $req->bindParam(':idRub', $idRub);
        $req->execute();

        header("Location: rubrique.php?idRub=$idRub");
        exit;
    }
}
?>

<div class="content">
    <div class="content_resize">
        <div class="mainbar">
            <div class="categorie">
                <h2>Nouvel article</h2>
                <?php if ($message): ?>
                    <p style="color:red;"><strong><?= htmlspecialchars($message) ?></strong></p>
                <?php endif; ?>
                <form action="ajouter_article.php?idRub=<?= $idRub ?>" method="post">
                    <ol>
                        <li><label>Titre de l'article</label>
                            <input type="text" name="titre" class="text" required></li>
                        <li><label>Contenu</label>
                            <textarea name="contenu" rows="8" required></textarea></li>
                        <li class="send">
                            <input type="submit" value="Publier" class="button">
                        </li>
                    </ol>
                </form>
            </div>
        </div>
        <div class="clr"></div>
    </div>
</div>

<?php include("footer.php"); ?>
