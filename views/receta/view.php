<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Receta $model */

$this->title = $model->titulo;
\yii\web\YiiAsset::register($this);
?>

<!-- Header: Título de la receta -->
<div class="receta-header mb-4">
    <div class="container">
        <h1 class="display-4 text-center mb-0"><?= Html::encode($model->titulo) ?></h1>
    </div>
</div>

<!-- Publicación -->
<div class="receta-article">
    <!-- Header de la publicación -->
    <div class="article-header mb-4">
        <!-- Imagen y Metadatos de la receta -->
        <div class="recipe-content mb-4 bg-light rounded overflow-hidden">
            <!-- Imagen de la receta -->
            <div class="recipe-image">
                <?php if ($model->imagen): ?>
                    <?= Html::img(Yii::getAlias('@web') . '/' . $model->imagen, [
                        'alt' => Html::encode($model->titulo),
                        'class' => 'img-fluid w-100',
                        'style' => 'max-height: 400px; object-fit: cover;'
                    ]) ?>
                <?php else: ?>
                    <div class="d-flex align-items-center justify-content-center bg-secondary text-white" 
                         style="height: 300px;">
                        <div class="text-center">
                            <i class="bi bi-image" style="font-size: 4rem;"></i>
                            <p class="mb-0 mt-3">Sin imagen disponible</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Metadatos de la receta -->
            <div class="recipe-meta p-3">
            <!-- Ingredientes -->
            <div class="ingredients-section mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold">Ingredientes:</span>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($model->recetaIngredientes as $recetaIngrediente): ?>
                            <span class="badge" style="background-color: #6c757d; color: white;">
                                <?= Html::encode($recetaIngrediente->ingrediente->nombre) ?>
                                <?php if ($recetaIngrediente->cantidad): ?>
                                    (<?= Html::encode($recetaIngrediente->cantidad) ?>)
                                <?php endif; ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Categoría -->
            <div class="category-section mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold">Categoría:</span>
                    <span class="badge" style="background-color: #6c757d; color: white;">
                        <?= Html::encode($model->categoria->nombre) ?>
                    </span>
                </div>
            </div>
            </div>
        </div>
    </div>

    <!-- Cuerpo del artículo -->
    <div class="article-body">
        
        <!-- Descripción de la receta -->
        <?php if ($model->descripcion): ?>
            <div class="recipe-description mb-4">
                <div class="p-3 bg-light rounded">
                    <?= Html::encode($model->descripcion) ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Fecha de publicación -->
        <div class="publication-date mb-3">
            <div>
                <small class="text-muted">
                    <i class="bi bi-calendar me-1"></i>
                    Publicado el <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
                </small>
            </div>
            <div>
                <small class="text-muted">
                    <i class="bi bi-person me-1"></i>
                    Publicado por: <?= Html::encode($model->usuario->nombre) ?>
                </small>
            </div>
        </div>

        <!-- Separador -->
        <hr class="my-4">

        <!-- Instrucciones paso a paso -->
        <div class="recipe-instructions">
            <h3 class="mb-4">Instrucciones</h3>
            <?php if (!empty($model->pasos)): ?>
                <div class="steps-container">
                    <?php foreach ($model->pasos as $index => $paso): ?>
                        <div class="step-item mb-4 p-3 border rounded">
                            <div class="d-flex align-items-start">
                                <div class="step-number me-3">
                                    <span class="badge bg-secondary fs-6"><?= $paso->numero ?></span>
                                </div>
                                <div class="step-content">
                                    <p class="mb-0"><?= Html::encode($paso->descripcion) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    No hay instrucciones disponibles para esta receta.
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Botones de acción para el propietario -->
        <?php if (!Yii::$app->user->isGuest && $model->usuario_id == Yii::$app->user->id): ?>
            <div class="owner-actions mb-4">
                <div class="alert alert-info">
                    <strong>Eres el propietario de esta receta</strong>
                </div>
                <div class="d-flex gap-2">
                    <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary flex-fill']) ?>
                    <?= Html::a('Eliminar', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger flex-fill',
                        'data' => [
                            'confirm' => '¿Estás seguro de que quieres eliminar esta receta?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Footer -->
<div class="article-footer mt-5">
    <div class="d-grid">
        <?= Html::a('← Volver al Inicio', ['site/index'], [
            'class' => 'btn btn-lg btn-outline-primary'
        ]) ?>
    </div>
</div>
