


<?php
// ───────────────────────────────
//  AFFICHAGE UTILISATEUR
// ───────────────────────────────
if (!empty($user)):
    $u = $user;

?>

    <!-- Affichage  -->
    <h1><?= $u->pseudo ?></h1>
    <p><?= $u->nom ?> <?= $u->prenom ?></p>

    <br>

    <!-- Ancien affichage -->
    <h3>Utilisateur trouvé :</h3>

    <p><b>ID :</b> <?= $u->id ?></p>
    <p><b>Pseudo :</b> <?= $u->pseudo ?></p>
    <p><b>Nom :</b> <?= $u->nom ?></p>
    <p><b>Prénom :</b> <?= $u->prenom ?></p>
    <p><b>Email :</b> <?= $u->mail ?></p>
    <p><b>Numéro de permis :</b> <?= $u->permis ?? "Aucun" ?></p>
<p><b>Photo :</b></p>
<img src="<?= $u->photo ?>"  
     >

    <hr>

<?php endif; ?>


<h2>Voyages proposés :</h2>

<?php if (empty($voyages)): ?>

    <p><em>Aucun voyage trouvé pour ce conducteur.</em></p>

<?php else: ?>

    <?php foreach ($voyages as $v): ?>

        <div style="margin-bottom:15px;">

            <h4>Voyage : <?= $v->id ?></h4>

            <!-- Conducteur -->
            <p>
                <b>Conducteur :</b>
                <?php if ($v->conducteur0): ?>
                    <?= $v->conducteur0->pseudo ?> 
                <?php else: ?>
                    <em>Conducteur introuvable</em>
                <?php endif; ?>
            </p>

            <!-- Trajet -->
            <?php if ($v->trajet0): ?>
                
                <p><b>Trajet :</b>
                    <?= $v->trajet0->depart ?> →
                    <?= $v->trajet0->arrivee ?>
                    (<?= $v->trajet0->distance ?> km)
                </p>
            <?php else: ?>
                <p><em>Trajet introuvable</em></p>
            <?php endif; ?>
             
            <!-- Type véhicule -->
            
              <?php if ($v->typeVehicule): ?>
                <p><b>Type de vehuicule :</b>
                    <?= $v->typeVehicule->typev ?> →
                   
                </p>
            <?php else: ?>
                <p><em>Type introuvable</em></p>
            <?php endif; ?>

            <!-- marque véhicule -->
          <?php if ($v->marqueVehicule): ?>
                <p><b>marque de vehuicule :</b>
                    <?= $v->marqueVehicule->marquev ?> →
                   
                </p>
            <?php else: ?>
                <p><em>marque introuvable</em></p>
            <?php endif; ?>
            <!-- Tarif -->
            
        
            <p><b>Tarif :</b> <?= $v->tarif ?> €</p>
              
            <!-- Places dispo -->
            <p><b>Places disponibles :</b>
                <?= $v->nbplacedispo ?? "<em>Non défini</em>" ?>
            </p>

            <!-- Bagages -->
            <p><b>Bagages :</b>
                <?= $v->nbbagage ?? "<em>Non défini</em>" ?>
            </p>

            <!-- Places réservées  -->
            <?php
                 
                $totalPlacesRes = 0;
                foreach ($v->reservations as $res) {
                    $totalPlacesRes += $res->nbplaceresa;
                    
                }
               

            ?>
            <p><b>Places réservées :</b> <?= $totalPlacesRes ?>  </p>

            

            <hr>

        </div>

    <?php endforeach; ?>

<?php endif; ?>






<h2>Mes réservations :</h2>

<?php if (empty($reservations)): ?>

    <p><em>Aucune réservation trouvée.</em></p>

<?php else: ?>

    <?php foreach ($reservations as $r): ?>
        
        <p> ville de depart : <?= $r->infoVoyage->trajet0->depart?> -> ville d'arriver : <?= $r->infoVoyage->trajet0->arrivee?></p>
        
        <p> conducteure : <?= $r->infoVoyage->conducteur0->pseudo?></p>
         <p> mail de conducteur : <?= $r->infoVoyage->conducteur0->mail?></p>
        
    <?php endforeach; ?>

<?php endif; ?>
