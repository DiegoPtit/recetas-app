<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "receta_ingrediente".
 *
 * @property int $receta_id
 * @property int $ingrediente_id
 * @property string|null $cantidad
 *
 * @property Ingrediente $ingrediente
 * @property Receta $receta
 */
class RecetaIngrediente extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'receta_ingrediente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cantidad'], 'default', 'value' => null],
            [['receta_id', 'ingrediente_id'], 'required'],
            [['receta_id', 'ingrediente_id'], 'integer'],
            [['cantidad'], 'string', 'max' => 50],
            [['receta_id', 'ingrediente_id'], 'unique', 'targetAttribute' => ['receta_id', 'ingrediente_id']],
            [['receta_id'], 'exist', 'skipOnError' => true, 'targetClass' => Receta::class, 'targetAttribute' => ['receta_id' => 'id']],
            [['ingrediente_id'], 'exist', 'skipOnError' => true, 'targetClass' => Ingrediente::class, 'targetAttribute' => ['ingrediente_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'receta_id' => Yii::t('app', 'Receta ID'),
            'ingrediente_id' => Yii::t('app', 'Ingrediente ID'),
            'cantidad' => Yii::t('app', 'Cantidad'),
        ];
    }

    /**
     * Gets query for [[Ingrediente]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIngrediente()
    {
        return $this->hasOne(Ingrediente::class, ['id' => 'ingrediente_id']);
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
