<?php

?>

<?php if (empty($resultats)): ?> 

    <p><em>Aucun voyage à afficher.</em></p>

<?php else: ?> 

    <h2>Résultats</h2>

    <?php foreach ($resultats as $r): ?>
        <?php $v = $r['voyage']; ?> 
        <?php  ?>

        <div class="resultat-voyage"> 

            <p>
                <b>Trajet :</b>
                <?= $v->trajet0->depart ?> 
                →
                <?= $v->trajet0->arrivee ?> 
                (<?= $v->trajet0->distance ?> km) 
            </p>

            <p>
                <b>Conducteur :</b>
                <?= $v->conducteur0->pseudo ?> 
            </p>
            <b>heure de depart  :</b>
                <?= $v->heuredepart ?> 
            </p>

            <p>
                <b>Places restantes :</b>
                <?= $r['placesRestantes'] ?> 
            </p>
           

            <?php if ($r['estComplet']): ?> 
                <p class="complet">
                    ❌ <b>COMPLET pour <?= $nbPersonnes ?> personne(s)</b>
                </p>
            <?php else: ?> 
                <p class="disponible">
                    ✅ <b>DISPONIBLE</b>
                </p>

                <p>
                    <b>Coût total :</b>
                    <?= number_format($r['coutTotal'], 2, ',', ' ') ?> € 
                </p>

                <button class="btn btn-success btn-reserver"
                        data-voyage-id="<?= $v->id ?>"
                        data-nb-personnes="<?= $nbPersonnes ?>">
                    Réserver ce voyage (<?= $nbPersonnes ?> pers.)
                </button>
            <?php endif; ?>

        </div>

    <?php endforeach; ?> 

<?php endif; ?> 
