<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "usuario".
 *
 * @property int $id
 * @property string $nombre
 * @property string $email
 * @property string $password_hash
 * @property string $authKey
 * @property string $accessToken
 * @property string $created_at
 * @property int $isadmon
 * @property string $google_id
 * @property string $google_access_token
 *
 * @property Receta[] $recetas
 */
class Usuario extends \yii\db\ActiveRecord implements IdentityInterface
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usuario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'email', 'password_hash', 'authKey', 'accessToken'], 'required'],
            [['created_at'], 'safe'],
            [['isadmon'], 'integer'],
            [['nombre', 'email'], 'string', 'max' => 100],
            [['password_hash', 'authKey', 'accessToken', 'google_access_token'], 'string', 'max' => 255],
            [['google_id'], 'string', 'max' => 50],
            [['email'], 'unique'],
            [['google_id'], 'unique', 'when' => function($model) {
                return !empty($model->google_id);
            }],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'nombre' => Yii::t('app', 'Nombre'),
            'email' => Yii::t('app', 'Email'),
            'password_hash' => Yii::t('app', 'Password Hash'),
            'authKey' => Yii::t('app', 'Auth Key'),
            'accessToken' => Yii::t('app', 'Access Token'),
            'created_at' => Yii::t('app', 'Created At'),
            'isadmon' => Yii::t('app', 'Is Admin'),
            'google_id' => Yii::t('app', 'Google ID'),
            'google_access_token' => Yii::t('app', 'Google Access Token'),
        ];
    }

    /**
     * Gets query for [[Recetas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRecetas()
    {
        return $this->hasMany(Receta::class, ['usuario_id' => 'id']);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id]);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['accessToken' => $token]);
    }

    /**
     * Finds user by username (email in this case)
     *
     * @param string $email
     * @return static|null
     */
    public static function findByUsername($email)
    {
        return static::findOne(['email' => $email]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->authKey;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->authKey = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new access token
     */
    public function generateAccessToken()
    {
        $this->accessToken = Yii::$app->security->generateRandomString();
    }

    /**
     * Finds user by Google ID
     *
     * @param string $googleId
     * @return static|null
     */
    public static function findByGoogleId($googleId)
    {
        return static::findOne(['google_id' => $googleId]);
    }

    /**
     * Checks if user is connected to Google
     *
     * @return bool
     */
    public function isConnectedToGoogle()
    {
        return !empty($this->google_id);
    }

    /**
     * Disconnects user from Google
     */
    public function disconnectFromGoogle()
    {
        $this->google_id = null;
        $this->google_access_token = null;
    }

}
