<?php
include("entete.php");
include("connexion.php");

if (!isset($_GET['idArt']) || !is_numeric($_GET['idArt'])) {
    echo "<p>Article invalide.</p>";
    include("footer.php");
    exit;
}

$idArt = (int)$_GET['idArt'];

// Affichage de l'article
$reqArticle = $cnn->prepare("SELECT a.*, m.nomMemb, m.typeMemb FROM article a
    INNER JOIN membre m ON a.idMemb = m.idMemb WHERE idArt = :idArt");
$reqArticle->bindParam(':idArt', $idArt, PDO::PARAM_INT);
$reqArticle->execute();
$article = $reqArticle->fetch();

if (!$article) {
    echo "<p>Article introuvable.</p>";
    include("footer.php");
    exit;
}

$titre = htmlspecialchars($article['titreArt']);
$contenu = nl2br(htmlspecialchars($article['contenuArt']));
$auteur = htmlspecialchars($article['nomMemb']);
$type = $article['typeMemb'];
$date = date('Y-m-d H:i:s', strtotime($article['dateArt']));
?>

<div class="content">
    <div class="content_resize">
        <div class="mainbar">
            <div class="categorie">
                <h2><?= $titre ?></h2>
                <p><strong><?= $contenu ?></strong></p>
                <p>Publié le <?= $date ?> par 
                    <span class="<?php 
                        echo ($type == 0) ? 'CouleurA' : (($type == 1) ? 'CouleurM' : 'CouleurU');
                    ?>">
                        <?= $auteur ?>
                    </span>
                </p>

                <?php if (isset($_SESSION['user_type']) && ($_SESSION['user_type'] == 0 || $_SESSION['user_type'] == 1)): ?>
    <p><a href="supprimer_article.php?idArt=<?= $idArt ?>&idRub=<?= $article['idRub'] ?>" onclick="return confirm('Supprimer cet article ?')">🗑 Supprimer l’article</a></p>
<?php endif; ?>


                <h3>Commentaires</h3>
                <?php
                $reqCommentaires = $cnn->prepare("
                    SELECT r.*, m.nomMemb, m.typeMemb 
                    FROM reponse r 
                    INNER JOIN membre m ON r.idMemb = m.idMemb
                    WHERE r.idArt = :idArt ORDER BY dateRep ASC
                ");
                $reqCommentaires->bindParam(':idArt', $idArt);
                $reqCommentaires->execute();

                while ($rep = $reqCommentaires->fetch()):
                    $avatar = strtoupper($rep['nomMemb'][0]);
                    $classe = ($rep['typeMemb'] == 0) ? 'CouleurA' : (($rep['typeMemb'] == 1) ? 'CouleurM' : 'CouleurU');
                    $contenuRep = nl2br(htmlspecialchars($rep['contenuRep']));
                    $dateRep = date('d/m/Y H:i', strtotime($rep['dateRep']));
                ?>
                  <div class="rubrique">
    <span class="avatar"><?= $avatar ?></span>
    <div class="rubrique-content">
        <span class="<?= $classe ?>"><?= htmlspecialchars($rep['nomMemb']) ?></span>
        <small><?= $dateRep ?></small>
        <p><?= $contenuRep ?></p>

        <?php if (isset($_SESSION['user_type']) && ($_SESSION['user_type'] == 0 || $_SESSION['user_type'] == 1)): ?>
            <a href="supprimer_commentaire.php?idRep=<?= $rep['idRep'] ?>&idArt=<?= $idArt ?>" onclick="return confirm('Supprimer ce commentaire ?')">
                🗑 Supprimer le commentaire
            </a>
        <?php endif; ?>
    </div>
</div>


                <?php endwhile; ?>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <h3>Ajouter un commentaire</h3>
                    <form action="article.php?idArt=<?= $idArt ?>" method="post">
                        <ol>
                            <li>
                                <textarea name="contenu" rows="6" class="text" required></textarea>
                            </li>
                            <li class="send">
                                <input type="submit" value="Répondre" class="button">
                            </li>
                        </ol>
                    </form>
                <?php else: ?>
                    <p><a href="ConnexionMembre.php">Connecte-toi</a> pour répondre.</p>
                <?php endif; ?>

                <?php
                // Enregistrement du commentaire
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id']) && !empty($_POST['contenu'])) {
                    $contenuRep = trim($_POST['contenu']);
                    $reqAjout = $cnn->prepare("INSERT INTO reponse(idMemb, idArt, contenuRep) VALUES(:idMemb, :idArt, :contenu)");
                    $reqAjout->bindParam(':idMemb', $_SESSION['user_id']);
                    $reqAjout->bindParam(':idArt', $idArt);
                    $reqAjout->bindParam(':contenu', $contenuRep);
                    $reqAjout->execute();
                    header("Location: article.php?idArt=$idArt");
                    exit;
                }
                ?>
            </div>
        </div>
        <div class="clr"></div>
    </div>
</div>

<?php include("footer.php"); ?>
