<?php

namespace app\models;

use yii\db\ActiveRecord;

class Reservation extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.reservation';
    }

    public function getinfoVoyage()
    {
        return $this->hasOne(Voyage::class, ['id' => 'voyage']);
    }

    public function getInternaute()
    {
        return $this->hasOne(Internaute::class, ['id' => 'voyageur']);
    }
    public static function getReservationsByVoyageId($voyageId)
{
    
     return self::findAll(['voyage' => $voyageId]);
}

}
