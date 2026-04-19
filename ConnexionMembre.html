<?php
session_start();
include("entete.php");
include("connexion.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $mdp = trim($_POST['mdp']);

    if (empty($email) || empty($mdp)) {
        $message = "Veuillez remplir tous les champs.";
    } else {
        $req = $cnn->prepare("SELECT * FROM membre WHERE idMemb = :email AND mdpMemb = :mdp");
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $mdp);
        $req->execute();
        $membre = $req->fetch();

        if ($membre) {
            $_SESSION['user_id'] = $membre['idMemb'];
            $_SESSION['user_nom'] = $membre['nomMemb'];
            $_SESSION['user_prenom'] = $membre['prenomMemb'];
            $_SESSION['user_type'] = $membre['typeMemb'];
            header("Location: index.php");
            exit;
        } else {
            $message = "Identifiants incorrects.";
        }
    }
}
?>

<div class="content">
    <div class="content_resize">
        <div class="mainbar">
            <div class="categorie">
                <h2>Connexion</h2>
                <?php if ($message): ?>
                    <p style="color:red;"><strong><?= htmlspecialchars($message) ?></strong></p>
                <?php endif; ?>
                <form action="ConnexionMembre.php" method="post">
                    <ol>
                        <li><label>Email</label><input type="email" name="email" class="text" required></li>
                        <li><label>Mot de passe</label><input type="password" name="mdp" class="text" required></li>
                        <li class="send"><input type="submit" value="Se connecter" class="button"></li>
                    </ol>
                </form>
            </div>
        </div>
        <div class="clr"></div>
    </div>
</div>

<?php include("footer.php"); ?>
