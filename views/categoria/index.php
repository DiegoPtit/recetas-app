<?php

use app\models\Categoria;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\CategoriaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Categorias');

// Registrar CSS personalizado para las tarjetas de categorías
$this->registerCss('
.category-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    padding: 20px;
}

.category-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.category-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}

.category-card-left {
    display: flex;
    align-items: center;
    flex-grow: 1;
}

.category-card-icon {
    font-size: 1.5rem;
    color: #007bff;
    margin-right: 15px;
    min-width: 24px;
}

.category-card-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #333;
    margin: 0;
    line-height: 1.4;
    flex-grow: 1;
}

.category-card-button {
    background: #007bff !important;
    border: none !important;
    padding: 8px 16px !important;
    color: white !important;
    text-decoration: none;
    font-weight: 500;
    border-radius: 6px;
    transition: background-color 0.3s ease;
    font-size: 0.9rem;
    white-space: nowrap;
}

.category-card-button:hover {
    background: #0056b3 !important;
    color: white !important;
    text-decoration: none;
}

.category-card-description {
    color: #6c757d;
    font-size: 0.9rem;
    line-height: 1.4;
    margin: 0;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.no-categories {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.no-categories i {
    font-size: 4rem;
    margin-bottom: 20px;
}

.admin-actions {
    margin-bottom: 30px;
    text-align: center;
}

.admin-actions .btn {
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.admin-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}
');
?>

<div class="categoria-index">
    <div class="container-fluid px-3">
        <div class="text-center mb-4">
            <h1 class="display-4 fw-bold text-primary"><?= Html::encode($this->title) ?></h1>
            <p class="lead text-muted">Explora nuestras categorías de recetas</p>
        </div>

        <?php 
        $categorias = $dataProvider->getModels();
        if (empty($categorias)): 
        ?>
            <div class="no-categories">
                <i class="bi bi-bookmarks"></i>
                <h3>No hay categorías disponibles</h3>
                <p>¡Crea la primera categoría para organizar las recetas!</p>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($categorias as $categoria): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="category-card" onclick="window.location.href='<?= Url::to(['receta/index', 'categoria_id' => $categoria->id]) ?>'">
                            <div class="category-card-header">
                                <div class="category-card-left">
                                    <i class="bi bi-bookmark-fill category-card-icon"></i>
                                    <h3 class="category-card-title">
                                        <?= Html::encode($categoria->nombre) ?>
                                    </h3>
                                </div>
                                
                                <?= Html::a(
                                    'Ver recetas →',
                                    ['site/index', 'categoria_id' => $categoria->id],
                                    [
                                        'class' => 'category-card-button',
                                        'onclick' => 'event.stopPropagation();'
                                    ]
                                ) ?>
                            </div>
                            
                            <?php if (!empty($categoria->descripcion)): ?>
                                <p class="category-card-description">
                                    <?= Html::encode($categoria->descripcion) ?>
                                </p>
                            <?php else: ?>
                                <p class="category-card-description">
                                    Descubre deliciosas recetas de <?= Html::encode($categoria->nombre) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($categorias)): ?>
            <div class="mt-4">
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
            </div>
        <?php endif; ?>

        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isadmon == 1): ?>
            <div class="admin-actions mt-5">
                <div class="text-center">
                    <button type="button" class="btn btn-success btn-lg px-4" data-bs-toggle="modal" data-bs-target="#createCategoryModal" title="Crear una nueva categoría">
                        <i class="bi bi-plus-circle me-2"></i>Crear nueva categoría
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
