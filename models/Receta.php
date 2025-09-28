<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "receta".
 *
 * @property int $id
 * @property int $usuario_id
 * @property int $categoria_id
 * @property string $titulo
 * @property string|null $descripcion
 * @property string|null $imagen
 * @property string $created_at
 *
 * @property Categoria $categoria
 * @property Ingrediente[] $ingredientes
 * @property Paso[] $pasos
 * @property RecetaIngrediente[] $recetaIngredientes
 * @property Usuario $usuario
 */
class Receta extends \yii\db\ActiveRecord
{
    // Atributos temporales para el formulario
    public $ingredientes_nombres = [];
    public $ingredientes_cantidades = [];
    public $pasos_descripciones = [];
    public $imagen_file;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'receta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descripcion', 'imagen'], 'default', 'value' => null],
            [['usuario_id', 'categoria_id', 'titulo'], 'required'],
            [['usuario_id', 'categoria_id'], 'integer'],
            [['descripcion'], 'string'],
            [['created_at'], 'safe'],
            [['titulo', 'imagen'], 'string', 'max' => 255],
            [['categoria_id'], 'exist', 'skipOnError' => true, 'targetClass' => Categoria::class, 'targetAttribute' => ['categoria_id' => 'id']],
            [['usuario_id'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::class, 'targetAttribute' => ['usuario_id' => 'id']],
            // Reglas para atributos temporales del formulario
            [['ingredientes_nombres', 'ingredientes_cantidades', 'pasos_descripciones'], 'safe'],
            [['imagen_file'], 'file', 
                'skipOnEmpty' => true, 
                'skipOnError' => true,
                'extensions' => 'png, jpg, jpeg, gif', 
                'maxSize' => 1024*1024*5, // 5MB max
                'wrongExtension' => 'Solo se permiten archivos de imagen (PNG, JPG, JPEG, GIF).',
                'tooBig' => 'El archivo es demasiado grande. Tamaño máximo permitido: 5MB.'
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'usuario_id' => Yii::t('app', 'Usuario ID'),
            'categoria_id' => Yii::t('app', 'Categoria ID'),
            'titulo' => Yii::t('app', 'Titulo'),
            'descripcion' => Yii::t('app', 'Descripcion'),
            'imagen' => Yii::t('app', 'Imagen'),
            'created_at' => Yii::t('app', 'Created At'),
        ];
    }

    /**
     * Gets query for [[Categoria]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoria()
    {
        return $this->hasOne(Categoria::class, ['id' => 'categoria_id']);
    }

    /**
     * Gets query for [[Ingredientes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIngredientes()
    {
        return $this->hasMany(Ingrediente::class, ['id' => 'ingrediente_id'])->viaTable('receta_ingrediente', ['receta_id' => 'id']);
    }

    /**
     * Gets query for [[Pasos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPasos()
    {
        return $this->hasMany(Paso::class, ['receta_id' => 'id']);
    }

    /**
     * Gets query for [[RecetaIngredientes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRecetaIngredientes()
    {
        return $this->hasMany(RecetaIngrediente::class, ['receta_id' => 'id']);
    }

    /**
     * Gets query for [[Usuario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsuario()
    {
        return $this->hasOne(Usuario::class, ['id' => 'usuario_id']);
    }

    /**
     * Verifica si hay un archivo de imagen válido para subir
     */
    public function hasValidImageFile()
    {
        return $this->imagen_file !== null && 
               is_object($this->imagen_file) && 
               $this->imagen_file->error === UPLOAD_ERR_OK &&
               !empty($this->imagen_file->tempName) &&
               file_exists($this->imagen_file->tempName);
    }

    /**
     * Maneja la carga de imagen
     */
    public function uploadImage()
    {
        if (!$this->hasValidImageFile()) {
            return true; // No hay archivo o no es válido, pero no es error
        }

        try {
            $uploadsPath = \Yii::getAlias('@webroot/uploads/');
            if (!file_exists($uploadsPath)) {
                if (!mkdir($uploadsPath, 0755, true)) {
                    \Yii::error('No se pudo crear el directorio de uploads: ' . $uploadsPath);
                    $this->addError('imagen_file', 'Error al crear directorio de uploads.');
                    return false;
                }
            }
            
            // Generar nombre único para el archivo
            $fileName = 'recipe_' . time() . '_' . uniqid() . '.' . $this->imagen_file->extension;
            $filePath = $uploadsPath . $fileName;
            
            // Intentar guardar el archivo
            if ($this->imagen_file->saveAs($filePath)) {
                $this->imagen = 'uploads/' . $fileName;
                return true;
            } else {
                \Yii::error('Error al guardar el archivo de imagen: ' . $filePath);
                $this->addError('imagen_file', 'Error al guardar la imagen.');
                return false;
            }
        } catch (\Exception $e) {
            \Yii::error('Excepción al subir imagen: ' . $e->getMessage());
            $this->addError('imagen_file', 'Error inesperado al subir la imagen: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Guarda los ingredientes de la receta
     */
    public function saveIngredientes()
    {
        // Eliminar ingredientes existentes si es una actualización
        RecetaIngrediente::deleteAll(['receta_id' => $this->id]);

        if (!empty($this->ingredientes_nombres)) {
            foreach ($this->ingredientes_nombres as $index => $nombreIngrediente) {
                if (!empty(trim($nombreIngrediente))) {
                    // Buscar o crear el ingrediente
                    $ingrediente = Ingrediente::findOne(['nombre' => trim($nombreIngrediente)]);
                    if (!$ingrediente) {
                        $ingrediente = new Ingrediente();
                        $ingrediente->nombre = trim($nombreIngrediente);
                        $ingrediente->save();
                    }

                    // Crear la relación receta-ingrediente
                    $recetaIngrediente = new RecetaIngrediente();
                    $recetaIngrediente->receta_id = $this->id;
                    $recetaIngrediente->ingrediente_id = $ingrediente->id;
                    $recetaIngrediente->cantidad = isset($this->ingredientes_cantidades[$index]) ? 
                        trim($this->ingredientes_cantidades[$index]) : null;
                    $recetaIngrediente->save();
                }
            }
        }
    }

    /**
     * Guarda los pasos de la receta
     */
    public function savePasos()
    {
        // Eliminar pasos existentes si es una actualización
        Paso::deleteAll(['receta_id' => $this->id]);

        if (!empty($this->pasos_descripciones)) {
            $numeroStep = 1;
            foreach ($this->pasos_descripciones as $descripcion) {
                if (!empty(trim($descripcion))) {
                    $paso = new Paso();
                    $paso->receta_id = $this->id;
                    $paso->numero = $numeroStep;
                    $paso->descripcion = trim($descripcion);
                    $paso->save();
                    $numeroStep++;
                }
            }
        }
    }

    /**
     * Elimina la receta con todos sus registros relacionados (eliminación en cascada)
     * @return bool true si la eliminación fue exitosa
     * @throws \Exception si hay un error durante la eliminación
     */
    public function deleteWithCascade()
    {
        $transaction = static::getDb()->beginTransaction();
        
        try {
            // 1. Eliminar todos los pasos asociados
            Paso::deleteAll(['receta_id' => $this->id]);
            
            // 2. Eliminar todas las relaciones con ingredientes
            RecetaIngrediente::deleteAll(['receta_id' => $this->id]);
            
            // 3. Eliminar el archivo de imagen si existe
            if ($this->imagen && file_exists(\Yii::getAlias('@webroot/' . $this->imagen))) {
                unlink(\Yii::getAlias('@webroot/' . $this->imagen));
            }
            
            // 4. Finalmente eliminar la receta
            $result = $this->delete();
            
            if ($result) {
                $transaction->commit();
                return true;
            } else {
                $transaction->rollBack();
                throw new \Exception('Error al eliminar la receta principal.');
            }
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            \Yii::error('Error en deleteWithCascade: ' . $e->getMessage());
            throw $e;
        }
    }

}
