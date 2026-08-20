<?php

namespace app\models;

use yii\db\ActiveRecord;

class Voyage extends ActiveRecord
{
    // Déclare la table de base de données associée à ce modèle ActiveRecord.
    public static function tableName()
    {
        return 'fredouil.voyage';
    }

    // Relation : le trajet (Trajet) associé à ce voyage.
    public function getTrajet0()
    {
        return $this->hasOne(Trajet::class, ['id' => 'trajet']);
    }

    // Relation : le conducteur (Internaute) de ce voyage.
    public function getConducteur0()
    {
        return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    }

    // Relation : le type de véhicule lié à ce voyage.
    public function getTypeVehicule()
    {
        return $this->hasOne(TypeVehicule::class, ['id' => 'idtypev']);
    }

    // Relation : la marque de véhicule liée à ce voyage.
    public function getMarqueVehicule()
    {
        return $this->hasOne(MarqueVehicule::class, ['id' => 'idmarquev']);
    }

    // Relation : toutes les réservations associées à ce voyage.
    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyage' => 'id']);
    }

    

    // Récupère tous les voyages qui correspondent à un id de trajet donné.
    public static function getVoyagesByTrajetId($trajetId)
    {
        return self::findAll(['trajet' => $trajetId]);
        
    }
}
