<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class Internaute extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'fredouil.internaute';
    }

    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    }

    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyageur' => 'id']);
    }
    public static function getUserByIdentifiant($pseudo)
    {
        return self::findOne(['pseudo' => $pseudo]);
    }

    // ====== IdentityInterface (auth sur table internaute) ======
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null; // non utilisé ici
    }

    public static function findByUsername($pseudo)
    {
        return static::findOne(['pseudo' => $pseudo]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null; // pas de "remember me" configuré
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    public function validatePassword($password)
    {
        return $this->pass === $password;
    }
}
