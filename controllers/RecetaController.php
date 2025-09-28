<?php

namespace app\controllers;

use app\models\Receta;
use app\models\RecetaSearch;
use app\models\Categoria;
use app\models\Ingrediente;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\web\Response;
use yii\helpers\Json;

/**
 * RecetaController implements the CRUD actions for Receta model.
 */
class RecetaController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Receta models with search functionality.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchTerm = $this->request->get('search');
        $recetas = null;

        // Si hay un término de búsqueda, realizar la búsqueda
        if (!empty($searchTerm)) {
            $query = Receta::find()
                ->with(['usuario', 'categoria'])
                ->where(['like', 'titulo', $searchTerm])
                ->orderBy(['id' => SORT_DESC]);
            
            $recetas = $query->all();
        }

        return $this->render('index', [
            'searchTerm' => $searchTerm,
            'recetas' => $recetas,
        ]);
    }

    /**
     * Displays a single Receta model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Receta model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Receta();
        
        // Obtener todas las categorías para el dropdown
        $categorias = Categoria::find()->orderBy('nombre')->all();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                // Establecer el usuario actual
                $model->usuario_id = \Yii::$app->user->id;
                
                // Manejar la carga de imagen
                $model->imagen_file = UploadedFile::getInstance($model, 'imagen_file');
                
                // Procesar los arrays de ingredientes y pasos desde el POST
                $post = $this->request->post();
                if (isset($post['ingredientes_nombres'])) {
                    $model->ingredientes_nombres = array_filter($post['ingredientes_nombres']);
                }
                if (isset($post['ingredientes_cantidades'])) {
                    $model->ingredientes_cantidades = $post['ingredientes_cantidades'];
                }
                if (isset($post['pasos_descripciones'])) {
                    $model->pasos_descripciones = array_filter($post['pasos_descripciones']);
                }
                
                // Validar el modelo (incluyendo el archivo)
                if ($model->validate()) {
                    // Subir imagen si se proporciona y es válida
                    if ($model->hasValidImageFile()) {
                        if (!$model->uploadImage()) {
                            // Los errores específicos ya están en el modelo
                            $errors = $model->getErrors('imagen_file');
                            $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Error al subir la imagen.';
                            \Yii::$app->session->setFlash('error', $errorMessage);
                            return $this->render('create', [
                                'model' => $model,
                                'categorias' => $categorias,
                            ]);
                        }
                    }
                    
                    // Limpiar el atributo imagen_file antes de guardar
                    $model->imagen_file = null;
                    
                    // Guardar el modelo principal (sin validación adicional)
                    if ($model->save(false)) {
                        // Guardar ingredientes y pasos
                        try {
                            $model->saveIngredientes();
                            $model->savePasos();
                            
                            \Yii::$app->session->setFlash('success', 'Receta creada exitosamente.');
                            return $this->redirect(['view', 'id' => $model->id]);
                        } catch (\Exception $e) {
                            \Yii::error('Error al guardar ingredientes/pasos: ' . $e->getMessage());
                            \Yii::$app->session->setFlash('error', 'Error al guardar los detalles de la receta.');
                        }
                    } else {
                        \Yii::$app->session->setFlash('error', 'Error al guardar la receta.');
                    }
                } else {
                    // Si hay errores de validación, mostrarlos
                    $errors = [];
                    foreach ($model->getErrors() as $attribute => $attrErrors) {
                        $errors = array_merge($errors, $attrErrors);
                    }
                    $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Por favor corrige los errores en el formulario.';
                    \Yii::$app->session->setFlash('error', $errorMessage);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'categorias' => $categorias,
        ]);
    }

    /**
     * Updates an existing Receta model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Obtener todas las categorías para el dropdown
        $categorias = Categoria::find()->orderBy('nombre')->all();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                // Manejar la carga de imagen
                $model->imagen_file = UploadedFile::getInstance($model, 'imagen_file');
                
                // Procesar los arrays de ingredientes y pasos desde el POST
                $post = $this->request->post();
                if (isset($post['ingredientes_nombres'])) {
                    $model->ingredientes_nombres = array_filter($post['ingredientes_nombres']);
                }
                if (isset($post['ingredientes_cantidades'])) {
                    $model->ingredientes_cantidades = $post['ingredientes_cantidades'];
                }
                if (isset($post['pasos_descripciones'])) {
                    $model->pasos_descripciones = array_filter($post['pasos_descripciones']);
                }
                
                // Validar el modelo (incluyendo el archivo)
                if ($model->validate()) {
                    // Subir imagen si se proporciona y es válida
                    if ($model->hasValidImageFile()) {
                        if (!$model->uploadImage()) {
                            // Los errores específicos ya están en el modelo
                            $errors = $model->getErrors('imagen_file');
                            $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Error al subir la imagen.';
                            \Yii::$app->session->setFlash('error', $errorMessage);
                            return $this->render('update', [
                                'model' => $model,
                                'categorias' => $categorias,
                            ]);
                        }
                    }
                    
                    // Limpiar el atributo imagen_file antes de guardar
                    $model->imagen_file = null;
                    
                    // Guardar el modelo principal (sin validación adicional)
                    if ($model->save(false)) {
                        // Guardar ingredientes y pasos
                        try {
                            $model->saveIngredientes();
                            $model->savePasos();
                            
                            \Yii::$app->session->setFlash('success', 'Receta actualizada exitosamente.');
                            return $this->redirect(['view', 'id' => $model->id]);
                        } catch (\Exception $e) {
                            \Yii::error('Error al actualizar ingredientes/pasos: ' . $e->getMessage());
                            \Yii::$app->session->setFlash('error', 'Error al actualizar los detalles de la receta.');
                        }
                    } else {
                        \Yii::$app->session->setFlash('error', 'Error al actualizar la receta.');
                    }
                } else {
                    // Si hay errores de validación, mostrarlos
                    $errors = [];
                    foreach ($model->getErrors() as $attribute => $attrErrors) {
                        $errors = array_merge($errors, $attrErrors);
                    }
                    $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Por favor corrige los errores en el formulario.';
                    \Yii::$app->session->setFlash('error', $errorMessage);
                }
            }
        }

        // Cargar datos existentes de ingredientes y pasos SOLO cuando se muestra el formulario
        $this->loadExistingData($model);

        return $this->render('update', [
            'model' => $model,
            'categorias' => $categorias,
        ]);
    }

    /**
     * Deletes an existing Receta model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Verificar que el usuario actual es el propietario de la receta
        if ($model->usuario_id != \Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('No tienes permisos para eliminar esta receta.');
        }
        
        try {
            // Eliminar en cascada: primero los registros relacionados, luego la receta
            $model->deleteWithCascade();
            
            \Yii::$app->session->setFlash('success', 'Receta eliminada exitosamente.');
        } catch (\Exception $e) {
            \Yii::error('Error al eliminar receta: ' . $e->getMessage());
            \Yii::$app->session->setFlash('error', 'Error al eliminar la receta. Por favor, inténtalo de nuevo.');
        }

        return $this->redirect(['site/index']);
    }

    /**
     * Endpoint AJAX para autocompletado de ingredientes
     * @return Response
     */
    public function actionAutoCompleteIngredientes($q = '')
    {
        \Yii::$app->response->format = Response::FORMAT_JSON;
        
        $ingredientes = Ingrediente::find()
            ->where(['like', 'nombre', $q])
            ->orderBy('nombre')
            ->limit(10)
            ->all();
            
        $result = [];
        foreach ($ingredientes as $ingrediente) {
            $result[] = [
                'id' => $ingrediente->id,
                'nombre' => $ingrediente->nombre,
                'value' => $ingrediente->nombre
            ];
        }
        
        return $result;
    }

    /**
     * Carga los datos existentes de ingredientes y pasos para el formulario de edición
     * @param Receta $model
     */
    protected function loadExistingData($model)
    {
        // Cargar ingredientes existentes desde la relación recetaIngredientes
        $ingredientesNombres = [];
        $ingredientesCantidades = [];
        
        if ($model->recetaIngredientes) {
            foreach ($model->recetaIngredientes as $recetaIngrediente) {
                if ($recetaIngrediente->ingrediente) {
                    $ingredientesNombres[] = $recetaIngrediente->ingrediente->nombre;
                    $ingredientesCantidades[] = $recetaIngrediente->cantidad ?? '';
                }
            }
        }
        
        $model->ingredientes_nombres = $ingredientesNombres;
        $model->ingredientes_cantidades = $ingredientesCantidades;
        
        // Cargar pasos existentes desde la relación pasos (ordenados por número)
        $pasosDescripciones = [];
        
        if ($model->pasos) {
            // Ordenar pasos por número antes de cargar
            $pasosOrdenados = $model->pasos;
            usort($pasosOrdenados, function($a, $b) {
                return $a->numero - $b->numero;
            });
            
            foreach ($pasosOrdenados as $paso) {
                $pasosDescripciones[] = $paso->descripcion;
            }
        }
        
        $model->pasos_descripciones = $pasosDescripciones;
    }

    /**
     * Finds the Receta model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Receta the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Receta::find()
            ->where(['id' => $id])
            ->with(['recetaIngredientes.ingrediente', 'pasos' => function($query) {
                $query->orderBy('numero');
            }, 'categoria', 'usuario'])
            ->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
