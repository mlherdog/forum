<?php
include('entete.php');
include('connexion.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $mdp = trim($_POST['mdp']);
    $mdp2 = trim($_POST['mdp2']);

    if (empty($nom) || empty($prenom) || empty($email) || empty($mdp) || empty($mdp2)) {
        $message = "Tous les champs sont obligatoires.";
    } elseif ($mdp !== $mdp2) {
        $message = "Les mots de passe ne correspondent pas.";
    } else {
        // Vérifie si l'email est déjà utilisé comme idMemb
        $verif = $cnn->prepare("SELECT COUNT(*) FROM membre WHERE idMemb = :email");
        $verif->bindParam(':email', $email, PDO::PARAM_STR);
        $verif->execute();

        if ($verif->fetchColumn() > 0) {
            $message = "Cet email est déjà utilisé.";
        } else {
            // Insertion
            $req = $cnn->prepare("INSERT INTO membre(idMemb, nomMemb, prenomMemb, mdpMemb, typeMemb) VALUES(:email, :nom, :prenom, :mdp, 2)");
            $req->bindParam(':email', $email);
            $req->bindParam(':nom', $nom);
            $req->bindParam(':prenom', $prenom);
            $req->bindParam(':mdp', $mdp); // tu peux remplacer par hash si besoin
            $req->execute();
            header("Location: connexion.php?inscription=ok");
            exit;
        }
    }
}
?>

<div class="content">
    <div class="content_resize">
        <div class="mainbar">
            <div class="categorie">
                <h2>Inscription</h2>
                <?php if ($message): ?>
                    <p style="color:red;"><strong><?= htmlspecialchars($message) ?></strong></p>
                <?php endif; ?>
                <form action="inscription.php" method="post">
                    <ol>
                        <li><label>Nom</label><input type="text" name="nom" class="text" required></li>
                        <li><label>Prénom</label><input type="text" name="prenom" class="text" required></li>
                        <li><label>Email</label><input type="email" name="email" class="text" required></li>
                        <li><label>Mot de passe</label><input type="password" name="mdp" class="text" required></li>
                        <li><label>Confirmer le mot de passe</label><input type="password" name="mdp2" class="text" required></li>
                        <li class="send"><input type="submit" value="S'inscrire" class="button"></li>
                    </ol>
                </form>
            </div>
        </div>
        <div class="clr"></div>
    </div>
</div>

<?php include('footer.php'); ?>
