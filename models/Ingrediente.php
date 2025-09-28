<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ingrediente".
 *
 * @property int $id
 * @property string $nombre
 *
 * @property RecetaIngrediente[] $recetaIngredientes
 * @property Receta[] $recetas
 */
class Ingrediente extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ingrediente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre'], 'required'],
            [['nombre'], 'string', 'max' => 100],
            [['nombre'], 'unique'],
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
        ];
    }

    /**
     * Gets query for [[RecetaIngredientes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRecetaIngredientes()
    {
        return $this->hasMany(RecetaIngrediente::class, ['ingrediente_id' => 'id']);
    }

    /**
     * Gets query for [[Recetas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRecetas()
    {
        return $this->hasMany(Receta::class, ['id' => 'receta_id'])->viaTable('receta_ingrediente', ['ingrediente_id' => 'id']);
    }

}
