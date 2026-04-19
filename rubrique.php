<?php
include('entete.php');
include('connexion.php');

$isUserLoggedIn = isset($_SESSION['user_id']);

if (!isset($_GET['idRub']) || !is_numeric($_GET['idRub'])) {
    header('Location: index.php');
    exit;
}

$idRub = (int)$_GET['idRub'];
?>

<div class="categorie">
    <?php
    $resultatRubrique = $cnn->prepare("SELECT * FROM rubrique WHERE idRub = :idRub");
    $resultatRubrique->bindParam(':idRub', $idRub, PDO::PARAM_INT);
    $resultatRubrique->execute();
    $rubrique = $resultatRubrique->fetch();

    if (!$rubrique) {
        echo "<p>Rubrique introuvable.</p>";
        include('footer.php');
        exit;
    }
    ?>
    <h2><?= htmlspecialchars($rubrique['nomRub']) ?></h2>

    <?php if ($isUserLoggedIn): ?>
        <center><a href="ajouter_article.php?idRub=<?= $idRub ?>" class="register-link ajouter">Ajouter un article</a></center>
    <?php endif; ?>

    <?php 
    $resultatArticles = $cnn->prepare("
        SELECT article.*, membre.nomMemb, membre.typeMemb 
        FROM article 
        INNER JOIN membre ON article.idMemb = membre.idMemb
        WHERE idRub = :idRub
        ORDER BY dateArt DESC
    ");
    $resultatArticles->bindParam(':idRub', $idRub, PDO::PARAM_INT);
    $resultatArticles->execute();

    while ($article = $resultatArticles->fetch()) {
        $resultatCountResponses = $cnn->prepare("SELECT COUNT(*) FROM reponse WHERE idArt = :idArt");
        $resultatCountResponses->bindParam(':idArt', $article['idArt'], PDO::PARAM_INT);
        $resultatCountResponses->execute();
        $responseCount = $resultatCountResponses->fetchColumn() + 1;

        $titreArticle = htmlspecialchars($article['titreArt']);
        $auteurArticle = htmlspecialchars($article['nomMemb']);
        $typeAuteurArticle = $article['typeMemb'];
        $dateArticle = strtotime($article['dateArt']);
        $dateAfficheArticle = date('d M Y, H:i', $dateArticle);

        // Dernier message
        $resultatDernierMessage = $cnn->prepare("
            SELECT nomMemb AS auteur, typeMemb, dateRep 
            FROM reponse 
            INNER JOIN membre ON reponse.idMemb = membre.idMemb 
            WHERE idArt = :idArt 
            ORDER BY dateRep DESC 
            LIMIT 1
        ");
        $resultatDernierMessage->bindParam(':idArt', $article['idArt'], PDO::PARAM_INT);
        $resultatDernierMessage->execute();
        $dernier = $resultatDernierMessage->fetch();

        $utiliseArticle = true;
        if ($dernier) {
            $auteurDernier = htmlspecialchars($dernier['auteur']);
            $typeAuteurDernier = $dernier['typeMemb'];
            $dateDernier = strtotime($dernier['dateRep']);
            $dateAfficheDernier = date('d M Y, H:i', $dateDernier);
            if ($dateDernier > $dateArticle) {
                $utiliseArticle = false;
            }
        }
    ?>

    <div class="rubrique">
        <p class="debut"><strong><a href="article.php?idArt=<?= $article['idArt'] ?>"><?= $titreArticle ?></a></strong></p>
        <p class="milieu"><?= $responseCount ?> message<?= ($responseCount != 1) ? 's' : '' ?></p>
        <p class="fin">
            <?php
            if ($utiliseArticle) {
                $couleur = 'CouleurU';
                if ($typeAuteurArticle == 0) $couleur = 'CouleurA';
                elseif ($typeAuteurArticle == 1) $couleur = 'CouleurM';

                echo '<span class="avatar">' . $auteurArticle[0] . '</span> par <span class="' . $couleur . '">' . $auteurArticle . '</span><br>le ' . $dateAfficheArticle;
            } else {
                $couleur = 'CouleurU';
                if ($typeAuteurDernier == 0) $couleur = 'CouleurA';
                elseif ($typeAuteurDernier == 1) $couleur = 'CouleurM';

                echo '<span class="avatar">' . $auteurDernier[0] . '</span> par <span class="' . $couleur . '">' . $auteurDernier . '</span><br>le ' . $dateAfficheDernier;
            }
            ?>
        </p>
    </div>

    <?php } ?>
</div>

<?php include('footer.php'); ?>
