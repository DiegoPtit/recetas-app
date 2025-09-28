<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "paso".
 *
 * @property int $id
 * @property int $receta_id
 * @property int $numero
 * @property string $descripcion
 *
 * @property Receta $receta
 */
class Paso extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'paso';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['receta_id', 'numero', 'descripcion'], 'required'],
            [['receta_id', 'numero'], 'integer'],
            [['descripcion'], 'string'],
            [['receta_id'], 'exist', 'skipOnError' => true, 'targetClass' => Receta::class, 'targetAttribute' => ['receta_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'receta_id' => Yii::t('app', 'Receta ID'),
            'numero' => Yii::t('app', 'Numero'),
            'descripcion' => Yii::t('app', 'Descripcion'),
        ];
    }

    /**
     * Gets query for [[Receta]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReceta()
    {
        return $this->hasOne(Receta::class, ['id' => 'receta_id']);
    }

}
