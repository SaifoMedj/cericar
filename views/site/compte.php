<?php
use yii\helpers\Url;
?>
<h1>Compte </h1>

<?php if (!$user): ?>

    <h2 id="login-section">Connexion </h2>
    <form id="login-form-ajax"
          action="<?= Url::to(['site/login-ajax']) ?>"
          method="post"
          class="form-recherche">
        <p><label>Pseudo</label><br><input type="text" name="pseudo" required class="form-control"></p>
        <p><label>Mot de passe</label><br><input type="password" name="pass" required class="form-control"></p>
        <p><button type="submit" class="btn btn-secondary">Se connecter</button></p>
    </form>

    <button id="toggle-signup" class="btn btn-outline-secondary" type="button">Inscription</button>

    <div id="signup-panel" style="display:none;">
        <h2 id="signup-section">Inscription</h2>
        <form id="signup-form-ajax"
              action="<?= Url::to(['site/signup-ajax']) ?>"
              method="post"
              class="form-recherche">
            <p><label>Pseudo</label><br><input type="text" name="pseudo" required class="form-control"></p>
            <p><label>Mot de passe</label><br><input type="password" name="pass" required class="form-control"></p>
            <p><label>Nom</label><br><input type="text" name="nom" required class="form-control"></p>
            <p><label>Prénom</label><br><input type="text" name="prenom" required class="form-control"></p>
            <p><label>Email</label><br><input type="email" name="mail" required class="form-control"></p>
            <p><label>Numéro de permis (optionnel)</label><br><input type="text" name="permis" class="form-control"></p>
            <p><label>Photo (URL optionnelle)</label><br><input type="url" name="photo" class="form-control"></p>
            <p><button type="submit" class="btn btn-secondary">Créer le compte</button></p>
        </form>
    </div>


<?php else: ?>

    <h2 class="section-title">Mes réservations</h2>
    <div class="section-block reservations-block">
        <?php if (empty($reservations)): ?>
            <p><em>Aucune réservation.</em></p>
        <?php else: ?>
            <?php foreach ($reservations as $res): ?>
                <?php $voyage = $res->infoVoyage; ?>
                <div class="resultat-voyage">
                    <p><b>Trajet :</b>
                        <?= $voyage->trajet0->depart ?? '?' ?> →
                        <?= $voyage->trajet0->arrivee ?? '?' ?>
                        (<?= $voyage->trajet0->distance ?? '?' ?> km)
                    </p>
                    <p><b>Conducteur :</b> <?= $voyage->conducteur0->pseudo ?? '?' ?></p>
                    <p><b>Places réservées :</b> <?= $res->nbplaceresa ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <h2 class="section-title">Mes voyages proposés</h2>
    <div class="section-block proposes-block">
        <?php if (empty($voyages)): ?>
            <p><em>Aucun voyage proposé.</em></p>
        <?php else: ?>
            <?php foreach ($voyages as $v): ?>
                <div class="resultat-voyage">
                    <p><b>Trajet :</b>
                        <?= $v->trajet0->depart ?? '?' ?> →
                        <?= $v->trajet0->arrivee ?? '?' ?>
                        (<?= $v->trajet0->distance ?? '?' ?> km)
                    </p>
                    <p><b>Tarif :</b> <?= $v->tarif ?> €/km/pers</p>
                    <p><b>Places dispo :</b> <?= $v->nbplacedispo ?></p>
                    <p><b>Bagages :</b> <?= $v->nbbagage ?></p>
                    <p><b>Contraintes :</b> <?= $v->contraintes ?: '<em>Aucune</em>' ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

<?php endif; ?>
