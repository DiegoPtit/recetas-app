<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\Receta $model */
/** @var yii\widgets\ActiveForm $form */
/** @var app\models\Categoria[] $categorias */

// Registrar archivos CSS y JS
$this->registerCssFile('@web/css/receta-form.css', ['depends' => [\yii\web\YiiAsset::class]]);
$this->registerJsFile('@web/js/receta-form.js?v=' . time(), ['depends' => [\yii\web\YiiAsset::class]]);

?>

<!-- Indicador de progreso -->
<div class="progress-indicator mb-4">
    <div class="container">
        <div class="progress-steps">
            <div class="progress-step active" data-step="1">
                <div class="step-circle">
                    <i class="bi bi-image"></i>
                </div>
                <div class="step-label">Imagen</div>
            </div>
            <div class="progress-line"></div>
            <div class="progress-step" data-step="2">
                <div class="step-circle">
                    <i class="bi bi-pencil"></i>
                </div>
                <div class="step-label">Información</div>
            </div>
            <div class="progress-line"></div>
            <div class="progress-step" data-step="3">
                <div class="step-circle">
                    <i class="bi bi-list-ul"></i>
                </div>
                <div class="step-label">Ingredientes</div>
            </div>
            <div class="progress-line"></div>
            <div class="progress-step" data-step="4">
                <div class="step-circle">
                    <i class="bi bi-check2-square"></i>
                </div>
                <div class="step-label">Instrucciones</div>
            </div>
        </div>
    </div>
</div>

<!-- Formulario con pasos -->
<div class="recipe-form-wizard">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data', 'id' => 'recipe-form'],
        'fieldConfig' => [
            'template' => "<div class=\"form-group mb-3\">{label}\n{input}\n{error}</div>",
        ],
    ]); ?>

    <!-- PASO 1: Imagen de la receta -->
    <div class="form-step active" id="step-1" data-step="1">
        <div class="step-content">
            <div class="step-header text-center mb-4">
                <h3 class="step-title">Sube una imagen de tu receta</h3>
                <p class="step-description text-muted">Una buena imagen hace que tu receta sea más atractiva</p>
            </div>
            
            <div class="recipe-content bg-light rounded overflow-hidden">
                <div class="recipe-image">
                    <div class="image-upload-container">
                        <div class="image-preview-container" id="image-preview-container" style="display: none;">
                            <img id="image-preview" src="#" alt="Preview" class="img-fluid w-100" style="max-height: 400px; object-fit: cover;">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2" id="remove-image">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                        
                        <div class="default-image-placeholder d-flex align-items-center justify-content-center bg-secondary text-white" 
                             id="default-placeholder" style="height: 400px;">
                            <div class="text-center">
                                <i class="bi bi-cloud-upload" style="font-size: 5rem;"></i>
                                <h4 class="mt-3">Arrastra tu imagen aquí</h4>
                                <p class="mb-0">o haz clic para seleccionar</p>
                                <small class="text-light">JPG, PNG, GIF - Máx. 5MB</small>
                            </div>
                        </div>
                        
                        <?= $form->field($model, 'imagen_file', [
                            'template' => '{input}{error}'
                        ])->fileInput([
                            'class' => 'form-control d-none',
                            'accept' => 'image/*',
                            'id' => 'imagen-file-input'
                        ]) ?>
                    </div>
                </div>
            </div>
            
            <div class="step-info mt-3">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    La imagen es opcional, pero una buena foto hace que tu receta destaque más.
                </div>
            </div>
        </div>
    </div>

    <!-- PASO 2: Información básica -->
    <div class="form-step" id="step-2" data-step="2">
        <div class="step-content">
            <div class="step-header text-center mb-4">
                <h3 class="step-title">Información de la receta</h3>
                <p class="step-description text-muted">Cuéntanos sobre tu deliciosa receta</p>
            </div>
            
            <div class="recipe-content bg-light rounded p-4">
                <div class="row">
                    <div class="col-md-8">
                        <?= $form->field($model, 'titulo')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'Ej: Pasta Carbonara Italiana',
                            'class' => 'form-control form-control-lg'
                        ])->label('Título de la Receta', ['class' => 'fw-bold']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'categoria_id')->dropDownList(
                            ArrayHelper::map($categorias, 'id', 'nombre'),
                            [
                                'prompt' => 'Seleccionar categoría...',
                                'class' => 'form-select form-control-lg'
                            ]
                        )->label('Categoría', ['class' => 'fw-bold']) ?>
                    </div>
                </div>

                <?= $form->field($model, 'descripcion')->textarea([
                    'rows' => 4,
                    'placeholder' => 'Describe brevemente tu receta, sus orígenes o algún dato interesante...',
                    'class' => 'form-control'
                ])->label('Descripción', ['class' => 'fw-bold']) ?>
            </div>
            
            <div class="step-info mt-3">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    El título y la categoría son obligatorios para continuar.
                </div>
            </div>
        </div>
    </div>

    <!-- PASO 3: Ingredientes -->
    <div class="form-step" id="step-3" data-step="3">
        <div class="step-content">
            <div class="step-header text-center mb-4">
                <h3 class="step-title">Ingredientes necesarios</h3>
                <p class="step-description text-muted">Lista todos los ingredientes que se necesitan</p>
            </div>
            
            <div class="recipe-content bg-light rounded p-4">
                <div class="ingredients-section">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="fw-bold fs-5">Lista de ingredientes:</span>
                        <button type="button" class="btn btn-outline-primary" id="add-ingredient">
                            <i class="bi bi-plus-circle"></i> Agregar Ingrediente
                        </button>
                    </div>
                    
                    <div id="ingredients-container" class="ingredients-list">
                        <!-- Los ingredientes se agregarán dinámicamente aquí -->
                    </div>
                </div>
            </div>
            
            <div class="step-info mt-3">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Los ingredientes se autocompletarán mientras escribes. Si no existe, se creará automáticamente.
                </div>
            </div>
        </div>
    </div>

    <!-- PASO 4: Instrucciones -->
    <div class="form-step" id="step-4" data-step="4">
        <div class="step-content">
            <div class="step-header text-center mb-4">
                <h3 class="step-title">Instrucciones paso a paso</h3>
                <p class="step-description text-muted">Explica cómo preparar tu receta de forma clara</p>
            </div>
            
            <div class="recipe-content bg-light rounded p-4">
                <div class="recipe-instructions">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="fw-bold fs-5">Pasos de preparación:</span>
                        <button type="button" class="btn btn-outline-success" id="add-step">
                            <i class="bi bi-plus-circle"></i> Agregar Paso
                        </button>
                    </div>
                    
                    <div id="steps-container" class="steps-container">
                        <!-- Los pasos se agregarán dinámicamente aquí -->
                    </div>
                </div>
            </div>
            
            <div class="step-info mt-3">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Los pasos vacíos serán ignorados automáticamente al guardar.
                </div>
            </div>
        </div>
    </div>

    <!-- Navegación entre pasos -->
    <div class="step-navigation mt-4">
        <div class="row">
            <div class="col-6">
                <button type="button" class="btn btn-outline-secondary btn-lg w-100" id="prev-step" style="display: none;">
                    <i class="bi bi-arrow-left me-2"></i>
                    Anterior
                </button>
            </div>
            <div class="col-6">
                <button type="button" class="btn btn-primary btn-lg w-100" id="next-step">
                    Siguiente
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>
                <button type="submit" class="btn btn-success btn-lg w-100" id="submit-recipe" style="display: none;">
                    <i class="bi bi-check-circle me-2"></i>
                    Guardar Receta
                </button>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<!-- Templates para elementos dinámicos -->
<script type="text/template" id="ingredient-template">
    <div class="ingredient-badge-item mb-3 p-3 bg-white rounded border">
        <div class="row align-items-center">
            <div class="col-md-6">
                <label class="form-label small text-muted">Ingrediente</label>
                <div class="ingredient-input-group position-relative">
                    <input type="text" name="ingredientes_nombres[]" class="form-control ingredient-input" 
                           placeholder="Ej: Pasta, Queso parmesano..." autocomplete="off">
                    <div class="autocomplete-suggestions"></div>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted">Cantidad</label>
                <input type="text" name="ingredientes_cantidades[]" class="form-control" 
                       placeholder="Ej: 200g, 1 taza...">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted">&nbsp;</label>
                <button type="button" class="btn btn-outline-danger w-100 remove-ingredient">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>
</script>

<script type="text/template" id="step-template">
    <div class="step-item mb-4 p-4 bg-white border rounded">
        <div class="d-flex align-items-start">
            <div class="step-number me-3">
                <span class="badge bg-secondary fs-6 step-number">1</span>
            </div>
            <div class="step-content flex-grow-1">
                <textarea name="pasos_descripciones[]" class="form-control step-textarea" 
                          rows="4" placeholder="Describe detalladamente este paso de la preparación..."></textarea>
            </div>
            <div class="step-actions ms-3">
                <button type="button" class="btn btn-outline-danger remove-step">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>
</script>

<?php
// Pasar datos a JavaScript
$isUpdate = !$model->isNewRecord;
$existingIngredients = [];
$existingSteps = [];

// Si estamos en modo edición, preparar los datos existentes
if ($isUpdate) {
    if (!empty($model->ingredientes_nombres)) {
        foreach ($model->ingredientes_nombres as $index => $nombre) {
            $existingIngredients[] = [
                'nombre' => $nombre,
                'cantidad' => isset($model->ingredientes_cantidades[$index]) ? $model->ingredientes_cantidades[$index] : ''
            ];
        }
    }
    
    if (!empty($model->pasos_descripciones)) {
        foreach ($model->pasos_descripciones as $index => $descripcion) {
            $existingSteps[] = [
                'numero' => $index + 1,
                'descripcion' => $descripcion
            ];
        }
    }
}

$this->registerJs("
    window.recetaForm = {
        autoCompleteUrl: '" . \yii\helpers\Url::to(['receta/auto-complete-ingredientes']) . "',
        currentStep: 1,
        totalSteps: 4,
        isUpdate: " . ($isUpdate ? 'true' : 'false') . ",
        existingIngredients: " . \yii\helpers\Json::encode($existingIngredients) . ",
        existingSteps: " . \yii\helpers\Json::encode($existingSteps) . ",
        existingImage: " . \yii\helpers\Json::encode($model->imagen ? Yii::getAlias('@web') . '/' . $model->imagen : null) . "
    };
    console.log('=== DATOS PASADOS DESDE PHP ===');
    console.log('isUpdate:', window.recetaForm.isUpdate);
    console.log('existingIngredients:', window.recetaForm.existingIngredients);
    console.log('existingSteps:', window.recetaForm.existingSteps);
    console.log('existingImage:', window.recetaForm.existingImage);
", \yii\web\View::POS_HEAD);
?>