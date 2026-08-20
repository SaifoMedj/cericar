<?php
use yii\helpers\Url;
?>
<h1>Proposer un voyage </h1>

<form id="proposer-form"
      action="<?= Url::to(['site/proposer-voyage']) ?>"
      method="post"
      class="form-recherche"
      novalidate>
    <p><label>Ville de départ</label><br><input type="text" name="depart" class="form-control"></p>
    <p><label>Ville d'arrivée</label><br><input type="text" name="arrivee" class="form-control"></p>
    <p><label>ID trajet (optionnel si villes saisies)</label><br><input type="number" name="trajetId" class="form-control"></p>
    <p><label>ID type véhicule</label><br><input type="number" name="typeId" class="form-control"></p>
    <p><label>ID marque</label><br><input type="number" name="marqueId" class="form-control"></p>
    <p><label>Tarif (€/km/personne)</label><br><input type="number" step="0.01" name="tarif" class="form-control"></p>
    <p><label>Places disponibles</label><br><input type="number" name="nbPlace" min="1" class="form-control"></p>
    <p><label>Bagages par personne</label><br><input type="number" name="nbBagage" min="0" class="form-control"></p>
    <p><label>Heure de départ (heure 0-23, ex: 8 ou 18)</label><br><input type="number" name="heureDepart" min="0" max="23" class="form-control"></p>
    <p><label>Contraintes (optionnel)</label><br><textarea name="contraintes" class="form-control"></textarea></p>
    <p><button type="submit" class="btn btn-primary">Proposer</button></p>
</form>
