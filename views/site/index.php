<?php

/** @var yii\web\View $this */
/** @var app\models\Receta[] $recetas */
/** @var app\models\Categoria|null $categoriaActual */
/** @var string $titulo */
/** @var string $subtitulo */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $categoriaActual !== null 
    ? 'Recetas de ' . $categoriaActual->nombre . ' - Blog Culinario'
    : 'Recetas - Blog Culinario';

// Registrar CSS personalizado
$this->registerCss('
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

.no-recipes {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.no-recipes i {
    font-size: 4rem;
    margin-bottom: 20px;
}
');
?>

<div class="site-index">
    <div class="container-fluid px-3">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary"><?= Html::encode($titulo) ?></h1>
            <p class="lead text-muted"><?= Html::encode($subtitulo) ?></p>
            
            <?php if ($categoriaActual !== null): ?>
                <div class="mt-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                        <?= Html::a(
                            '<i class="bi bi-arrow-left me-2"></i>Ver todas las recetas',
                            ['site/index'],
                            ['class' => 'btn btn-outline-primary btn-lg px-4']
                        ) ?>
                        <?= Html::a(
                            'Ver más categorías<i class="bi bi-arrow-right ms-2"></i>',
                            ['categoria/index'],
                            ['class' => 'btn btn-primary btn-lg px-4']
                        ) ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="mt-4">
                    <div class="d-flex justify-content-center">
                        <?= Html::a(
                            'Explorar por categorías<i class="bi bi-bookmarks ms-2"></i>',
                            ['categoria/index'],
                            ['class' => 'btn btn-primary btn-lg px-5']
                        ) ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (empty($recetas)): ?>
            <div class="no-recipes">
                <i class="bi bi-journal-bookmark"></i>
                <?php if ($categoriaActual !== null): ?>
                    <h3>No hay recetas en la categoría "<?= Html::encode($categoriaActual->nombre) ?>"</h3>
                    <p>¡Sé el primero en compartir una receta de <?= Html::encode($categoriaActual->nombre) ?>!</p>
                <?php else: ?>
                    <h3>No hay recetas disponibles</h3>
                    <p>¡Sé el primero en compartir una deliciosa receta!</p>
                <?php endif; ?>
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
    </div>
</div>
