
          <?php
          include('entete.php');
      include('connexion.php');

      

    
          $resultat = $cnn->prepare("SELECT * FROM categorie");
         
          $resultat->execute();
          while ($categorie = $resultat->fetch()) {

            $resultatRubrique = $cnn->prepare("SELECT * FROM rubrique WHERE idCat = :idCat");
            $resultatRubrique->bindParam(':idCat', $categorie['idCat'], PDO::PARAM_INT);
            $resultatRubrique->execute();
      ?>

      <div class="categorie">

              <h2><?php echo $categorie['nomCat']; ?></h2>
              
     

          <?php
          while ($rubrique = $resultatRubrique->fetch()) {

              $rubriqueUrl = "rubrique.php?idRub=" . $rubrique['idRub'];
          ?>
              <div class="rubrique">
                  <p class="debut"><strong><a href="<?php echo $rubriqueUrl; ?>"><?php echo $rubrique['nomRub']; ?></a></strong><br>
                  <span class="descriptionrubrique"><?php echo $rubrique['descRub']; ?></span></p>
                  <p class="milieu">
                  <?php
                    //Requête qui compte le nombre d'articles de $rubrique['idRub']
                    $resultatArt = $cnn->prepare("SELECT count(*) as Nb FROM article WHERE idRub = :idRub");
                    $resultatArt->bindParam(':idRub', $rubrique['idRub'], PDO::PARAM_INT);
                    $resultatArt->execute();
                    $ligneArt=$resultatArt->fetch();
                    $NbMess=$ligneArt['Nb'];
                    //Requête qui compte le nombre de reponses aux articles de $rubrique['idRub']
                    $resultatRep = $cnn->prepare("SELECT count(*) as Nb FROM article inner join reponse on article.idArt=reponse.idArt WHERE idRub = :idRub");
                    $resultatRep->bindParam(':idRub', $rubrique['idRub'], PDO::PARAM_INT);
                    $resultatRep->execute();
                    $ligneRep=$resultatRep->fetch();
                    $NbMess+=$ligneRep['Nb'];

                    echo $NbMess;
                  ?>
                    <br>messages</p>
                  <p class="fin"> 

                  <?php
                  $resultatDernierMessage = $cnn->prepare("
                          SELECT titreArt, nomMemb AS auteur,dateArt,typeMemb
                          FROM article
                          inner JOIN membre ON article.idMemb = membre.idMemb
                          WHERE article.idRub = :idRub
                          ORDER BY article.dateArt DESC
                          LIMIT 1");
                      $resultatDernierMessage->bindParam(':idRub', $rubrique['idRub'], PDO::PARAM_INT);
                      $resultatDernierMessage->execute();
                      $dernierMessage = $resultatDernierMessage->fetch();

                      if ($dernierMessage) {
                          $titreMessageA = $dernierMessage['titreArt'];
                          $auteurMessageA = $dernierMessage['auteur'];
                          $typeMessageA = $dernierMessage['typeMemb'];
                          $dateA =$dernierMessage['dateArt'];
                          $dateMessageA = date('d M Y, H:i', strtotime($dernierMessage['dateArt'])); // Format de la date
                      } 
                      else {
                        $dateA="";
                      }
                      $resultatDernierMessage = $cnn->prepare("
                          SELECT titreArt, nomMemb AS auteur, dateRep, typeMemb
                          FROM article
                          inner JOIN reponse on article.idArt = reponse.idArt
                          inner JOIN membre ON reponse.idMemb = membre.idMemb
                          WHERE article.idRub = :idRub
                          ORDER BY dateRep DESC
                          LIMIT 1");
                      $resultatDernierMessage->bindParam(':idRub', $rubrique['idRub'], PDO::PARAM_INT);
                      $resultatDernierMessage->execute();
                      $dernierMessage = $resultatDernierMessage->fetch();

                      if ($dernierMessage) {
                          $titreMessageR = $dernierMessage['titreArt'];
                          $auteurMessageR = $dernierMessage['auteur'];
                          $typeMessageR = $dernierMessage['typeMemb'];
                          $dateR =$dernierMessage['dateRep'];
                          $dateMessageR = date('d M Y, H:i', strtotime($dernierMessage['dateRep'])); // Format de la date
                      } 
                      if ($dateA !=""){
                        if ($dateA > $dateR) {
                            echo '<span class="avatar">'.$auteurMessageA[0].'</span>';
                            echo '<strong>'.$titreMessageA.' </strong><br>
                            par <span class="';
                            if ($typeMessageA==0) echo 'CouleurA';
                            if ($typeMessageA==1) echo 'CouleurM';
                            if ($typeMessageA==2) echo 'CouleurU';
                            echo '">'.$auteurMessageA.'</span><br>
                            le '.$dateMessageA;
                        }
                        else {

                             echo '<span class="avatar">'.$auteurMessageR[0].'</span>';
                            echo '<strong>'.$titreMessageR.' </strong><br>
                            par <span class="';
                            if ($typeMessageR==0) echo 'CouleurA';
                            if ($typeMessageR==1) echo 'CouleurM';
                            if ($typeMessageR==2) echo 'CouleurU';
                            echo '">'.$auteurMessageR.'</span><br>
                            le '.$dateMessageR;
                        }
                    }
                      ?>

                   
                  
                    
                     

                      
                  </p>

              </div>
          <?php
          };
          ?>
      </div>
      <?php
          
      
      }
      ?>
   
      <div class="clr"></div>
    </div>
  </div>


  <?php include('footer.php'); ?>
