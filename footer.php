<?php
include('connexion.php');

$resultat = $cnn->prepare("SELECT count(*) as Nb FROM article");
$resultat->execute();
$article = $resultat->fetch();
$NbArt = $article['Nb'];

$resultat = $cnn->prepare("SELECT count(*) as Nb FROM reponse");
$resultat->execute();
$reponse = $resultat->fetch();
$NbMess = $reponse['Nb'] + $NbArt;

$resultat = $cnn->prepare("SELECT count(*) as Nb FROM membre");
$resultat->execute();
$membre = $resultat->fetch();
$NbMembre = $membre['Nb'];

$resultat = $cnn->prepare("SELECT nomMemb, dateIns FROM membre ORDER BY dateIns DESC LIMIT 1");
$resultat->execute();
$lastUser = $resultat->fetch();
$nomDernier = $lastUser['nomMemb'];
$dateDernier = date("d/m/Y", strtotime($lastUser['dateIns']));
?>

<div class="footer">
    <div class="footer_resize">
        <div class="clr"></div>
        <div class="stats">
            <p>Nb d'articles : <em><?= $NbArt ?></em></p>
            <p>Nb de messages : <em><?= $NbMess ?></em></p>
            <p>Nb de membres : <em><?= $NbMembre ?></em></p>
            <p>L'utilisateur le plus récent : <em><?= htmlspecialchars($nomDernier) ?></em> le <?= $dateDernier ?></p>
        </div>
        <p class="lf">Copyright &copy; 2010 <a href="#">SiteName</a> - All Rights Reserved</p>
        <p class="rf">Design by <a href="http://www.coolwebtemplates.net/">Cool Website Templates</a></p>
    </div>
</div>
