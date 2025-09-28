<?php

/** @var yii\web\View $this */
/** @var app\models\Receta[] $recetas */
/** @var string $searchTerm */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Buscar Recetas - Blog Culinario';

// Registrar CSS personalizado similar al de site/index.php
$this->registerCss('
.search-form {
    max-width: 600px;
    margin: 0 auto 40px auto;
}

.search-input {
    border: 1px solid #ddd;
    border-radius: 50px;
    padding: 15px 25px;
    font-size: 1.1rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.search-input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    transition: all 0.3s ease;
}

.search-button {
    border-radius: 50px;
    padding: 15px 30px;
    font-size: 1.1rem;
    font-weight: 600;
    background: #007bff;
    color: white;
    border: none;
    transition: all 0.3s ease;
}

.search-button:hover {
    background: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.recipe-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 400px;
    display: flex;
    flex-direction: column;
}

.recipe-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.recipe-card-header {
    height: 60%;
    position: relative;
    overflow: hidden;
    background: #f8f9fa;
}

.recipe-card-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

.recipe-card-body {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.recipe-card-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #333;
    margin: 0 0 15px 0;
    line-height: 1.4;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.recipe-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.recipe-card-category {
    background: #e9ecef;
    color: #495057;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
    text-transform: capitalize;
}

.recipe-card-button {
    background: none !important;
    border: none !important;
    padding: 0 !important;
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
    cursor: pointer;
}

.recipe-card-button:hover {
    color: #0056b3;
    text-decoration: none;
}

.no-results {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.no-results i {
    font-size: 4rem;
    margin-bottom: 20px;
}

.btn-category {
    padding: 8px 16px !important;
    font-size: 0.9rem;
    line-height: 1.2;
}

.btn-category i {
    font-size: 0.9rem;
}
');
?>

<div class="search-page">
    <!-- Sección de búsqueda -->
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="display-4 fw-bold">Buscar una receta</h1>
        </div>
        
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['receta/index'],
            'options' => ['class' => 'search-form']
        ]); ?>
        
        <div class="row g-3 align-items-end">
            <div class="col-md-8">
                <?= Html::textInput('search', 
                    $searchTerm ?? '', 
                    [
                        'class' => 'form-control search-input',
                        'placeholder' => 'Escribe el nombre de la receta...',
                        'autofocus' => true
                    ]
                ) ?>
            </div>
            <div class="col-md-4">
                <?= Html::submitButton(
                    '<i class="bi bi-search me-2"></i>Buscar',
                    ['class' => 'btn search-button w-100']
                ) ?>
            </div>
        </div>
        
        <?php ActiveForm::end(); ?>
    </div>

    <!-- Resultados de búsqueda -->
    <div class="container">
        <?php if (isset($searchTerm) && !empty($searchTerm)): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="h4 text-muted">
                        Resultados para: <strong>"<?= Html::encode($searchTerm) ?>"</strong>
                        <?php if (isset($recetas)): ?>
                            <span class="badge bg-primary ms-2"><?= count($recetas) ?> resultado<?= count($recetas) !== 1 ? 's' : '' ?></span>
                        <?php endif; ?>
                    </h2>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($recetas)): ?>
            <?php if (empty($recetas)): ?>
                <div class="no-results">
                    <i class="bi bi-search text-muted"></i>
                    <h3>No se encontraron recetas</h3>
                    <p>No encontramos recetas que coincidan con tu búsqueda.</p>
                    <p>Intenta con palabras diferentes o explora nuestras categorías.</p>
                     <div class="mt-4">
                         <?= Html::a(
                             '<i class="bi bi-grid-3x3-gap me-2"></i>Ver todas las categorías',
                             ['categoria/index'],
                             ['class' => 'btn btn-primary btn-category']
                         ) ?>
                     </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($recetas as $receta): ?>
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="recipe-card">
                                <div class="recipe-card-header">
                                    <?php if (!empty($receta->imagen)): ?>
                                        <?= Html::img(Yii::getAlias('@web') . '/' . $receta->imagen, [
                                            'alt' => Html::encode($receta->titulo),
                                            'class' => 'recipe-card-image'
                                        ]) ?>
                                    <?php else: ?>
                                        <div class="recipe-card-image d-flex align-items-center justify-content-center bg-light">
                                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="recipe-card-body">
                                    <h3 class="recipe-card-title">
                                        <?= Html::encode($receta->titulo) ?>
                                    </h3>
                                    
                                    <div class="recipe-card-footer">
                                        <span class="recipe-card-category">
                                            <?= Html::encode($receta->categoria->nombre) ?>
                                        </span>
                                        <?= Html::a(
                                            'Ver la receta →',
                                            ['receta/view', 'id' => $receta->id],
                                            ['class' => 'recipe-card-button']
                                        ) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Mostrar sugerencias cuando no hay búsqueda -->
            <div class="text-center">
                <div class="row">
                    <div class="col-12">
                        
                        <p class="text-muted">O explora nuestras categorías</p>
                        <?= Html::a(
                            '<i class="bi bi-grid-3x3-gap me-2"></i>Ver todas las categorías',
                            ['categoria/index'],
                            ['class' => 'btn btn-outline-primary btn-category']
                        ) ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
