<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Receta $model */
/** @var app\models\Categoria[] $categorias */

$this->title = 'Editar Receta: ' . $model->titulo;
\yii\web\YiiAsset::register($this);
?>

<!-- Header: Título de la receta -->
<div class="receta-header mb-4">
    <div class="container">
        <h1 class="display-4 text-center mb-0">Editar Receta</h1>
    </div>
</div>

<!-- Formulario como artículo -->
<div class="receta-article">
    <!-- Mostrar mensajes flash -->
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            <?= Yii::$app->session->getFlash('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?= Yii::$app->session->getFlash('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?= $this->render('_form', [
        'model' => $model,
        'categorias' => $categorias,
    ]) ?>
</div>

<!-- Footer -->
<div class="article-footer mt-5">
    <div class="d-grid">
        <?= Html::a('← Volver a la Receta', ['view', 'id' => $model->id], [
            'class' => 'btn btn-lg btn-outline-primary'
        ]) ?>
    </div>
</div>
