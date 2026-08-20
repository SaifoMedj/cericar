<?php
use yii\helpers\Url; 
?>
<h1>Rechercher un voyage</h1>


<form id="search-form"
      action="<?= Url::to(['site/rechercher-voyage']) ?>"
      method="get"
      class="form-recherche">
    <p>
        <label>Ville de départ :</label><br>
        <input type="text" name="depart" required class="form-control">
    </p>
    <p>
        <label>Ville d’arrivée :</label><br>
        <input type="text" name="arrivee" required class="form-control"> 
    </p>
    <p>
        <label>Nombre de personnes :</label><br>
        <input type="number" name="nbPersonnes" min="1" value="1" required class="form-control"> 
    </p>
    <p><button type="submit" class="btn btn-primary">Rechercher</button></p> 
</form>

<hr>
<div id="resultats"></div> 

<?php































