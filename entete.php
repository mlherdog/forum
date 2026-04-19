<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Affichage conditionnel pour l'admin
$isAdmin = (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 0);
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Forum SIO</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="style.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="js/cufon-yui.js"></script>
<script type="text/javascript" src="js/arial.js"></script>
<script type="text/javascript" src="js/cuf_run.js"></script>
</head>
<body>
<!-- START PAGE SOURCE -->
<div class="main">
  <div class="header">
    <div class="header_resize">
      <div class="logo">
        <h1><a href="index.php">Forum du BTS SIO</a></h1>
      </div>
      <div class="clr"></div>
      <div class="menu_nav">

        <!-- DROITE : Connexion/Déconnexion -->
        <div class="searchform">
          <ul>
            <?php if (isset($_SESSION['user_id'])): ?>
              <li><a href="deconnexion.php">Déconnexion</a></li>
              <li><span style="color:#6ec1f3;">Bienvenue <?= htmlspecialchars($_SESSION['user_nom']) ?></span></li>
            <?php else: ?>
              <li><a href="ConnexionMembre.php">Connexion</a></li>
              <li><a href="inscriptionMembre.php">Inscription</a></li>
            <?php endif; ?>
          </ul>
        </div>

        <!-- GAUCHE : Menu principal -->
        <ul>
          <li class="active"><a href="index.php">Home</a></li>
          <?php if ($isAdmin): ?>
            <li><a href="admin.php">Admin</a></li>
          <?php endif; ?>
        </ul>
        
      </div>
    </div>
  </div>

  <div class="content">
    <div class="content_resize">
      <div class="mainbar">
