<?php
include("entete.php");
include("connexion.php");

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 0) {
    echo "<p>Accès refusé. Cette page est réservée aux administrateurs.</p>";
    include("footer.php");
    exit;
}

// Ajout de rubrique
if (isset($_POST['ajouter_rubrique'])) {
    $nomRub = trim($_POST['nomRub']);
    $idCat = (int)$_POST['idCat'];
    if (!empty($nomRub)) {
        $req = $cnn->prepare("INSERT INTO rubrique (nomRub, idCat) VALUES (:nomRub, :idCat)");
        $req->bindParam(':nomRub', $nomRub);
        $req->bindParam(':idCat', $idCat);
        $req->execute();
        header("Location: admin.php");
        exit;
    }
}

// Suppression de rubrique
if (isset($_GET['supprRub'])) {
    $idRub = (int)$_GET['supprRub'];
    $cnn->prepare("DELETE FROM rubrique WHERE idRub = :idRub")->execute([':idRub' => $idRub]);
    header("Location: admin.php");
    exit;
}

// Promotion utilisateur
if (isset($_GET['promouvoir'])) {
    $idMemb = $_GET['promouvoir'];
    $cnn->prepare("UPDATE membre SET typeMemb = 1 WHERE idMemb = :id")->execute([':id' => $idMemb]);
    header("Location: admin.php");
    exit;
}

// Suppression utilisateur
if (isset($_GET['supprUser'])) {
    $idMemb = $_GET['supprUser'];
    $cnn->prepare("DELETE FROM membre WHERE idMemb = :id")->execute([':id' => $idMemb]);
    header("Location: admin.php");
    exit;
}
?>

<div class="content">
  <div class="content_resize">
    <div class="mainbar">
      <div class="categorie">
        <h2>Administration</h2>

        <h3>Ajouter une rubrique</h3>
        <form method="post" action="admin.php">
          <ol>
            <li><label>Nom de la rubrique</label>
              <input type="text" name="nomRub" class="text" required></li>
            <li><label>Catégorie</label>
              <select name="idCat" required>
                <?php
                $cats = $cnn->query("SELECT * FROM categorie");
                while ($cat = $cats->fetch()):
                ?>
                  <option value="<?= $cat['idCat'] ?>"><?= htmlspecialchars($cat['nomCat']) ?></option>
                <?php endwhile; ?>
              </select>
            </li>
            <li class="send"><input type="submit" name="ajouter_rubrique" value="Ajouter" class="button"></li>
          </ol>
        </form>

        <h3>Rubriques existantes</h3>
        <ul>
          <?php
          $rubriques = $cnn->query("SELECT rubrique.*, nomCat FROM rubrique INNER JOIN categorie ON rubrique.idCat = categorie.idCat");
          while ($rub = $rubriques->fetch()):
          ?>
            <li>
              <?= htmlspecialchars($rub['nomRub']) ?> (catégorie : <?= htmlspecialchars($rub['nomCat']) ?>)
              - <a href="admin.php?supprRub=<?= $rub['idRub'] ?>" onclick="return confirm('Supprimer cette rubrique ?')">Supprimer</a>
            </li>
          <?php endwhile; ?>
        </ul>

        <h3>Utilisateurs</h3>
        <ul>
          <?php
          $membres = $cnn->query("SELECT * FROM membre WHERE typeMemb != 0");
          while ($m = $membres->fetch()):
          ?>
            <li>
              <?= htmlspecialchars($m['nomMemb']) ?> (<?= $m['idMemb'] ?>) - rôle : 
              <?= ($m['typeMemb'] == 1) ? 'Modérateur' : 'Utilisateur' ?>
              <?php if ($m['typeMemb'] == 2): ?>
                - <a href="admin.php?promouvoir=<?= $m['idMemb'] ?>">Promouvoir Modérateur</a>
              <?php endif; ?>
              - <a href="admin.php?supprUser=<?= $m['idMemb'] ?>" onclick="return confirm('Supprimer ce membre ?')">Supprimer</a>
            </li>
          <?php endwhile; ?>
        </ul>

      </div>
    </div>
    <div class="clr"></div>
  </div>
</div>

<?php include("footer.php"); ?>
