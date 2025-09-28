<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
$this->registerLinkTag(['rel' => 'stylesheet', 'href' => 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<header id="header">
    <nav class="navbar navbar-light bg-light fixed-top d-flex justify-content-center align-items-center shadow-sm">
        <div class="navbar-brand m-0">
            <a href="<?= Yii::$app->homeUrl ?>" class="text-dark text-decoration-none d-flex align-items-center">
                <?= Html::encode(Yii::$app->name) ?>
                <i class="bi bi-book ms-2"></i>
            </a>
        </div>
    </nav>
</header>

<main id="main" role="main" style="margin-top: 80px; margin-bottom: 80px;">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<!-- FAB para crear nueva receta, no mostrar si no esta logueado -->
<div class="fab-container">
    <?php if (!Yii::$app->user->isGuest): ?>
    <?= \yii\helpers\Html::a(
        '<i class="bi bi-plus fs-3"></i>',
        ['receta/create'],
        [
            'class' => 'btn btn-primary rounded-circle shadow-lg fab-button',
            'title' => 'Crear nueva receta',
            'style' => 'position: fixed; bottom: 100px; right: 20px; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; z-index: 1000;'
        ]
    ) ?>
    <?php endif; ?>
</div>

<footer id="footer" class="fixed-bottom py-3 bg-light shadow-sm">
    <div class="container">
        <div class="d-flex justify-content-center align-items-center gap-4">
            <?= \yii\helpers\Html::a(
                '<i class="bi bi-house-door fs-4"></i>',
                Yii::$app->homeUrl,
                ['class' => 'text-decoration-none text-dark']
            ) ?>
            <?= \yii\helpers\Html::a(
                '<i class="bi bi-search fs-4"></i>',
                ['receta/index'],
                ['class' => 'text-decoration-none text-dark', 'title' => 'Buscar Recetas']
            ) ?>
            <?= \yii\helpers\Html::a(
                '<i class="bi bi-grid-3x3-gap fs-4"></i>',
                ['categoria/index'],
                ['class' => 'text-decoration-none text-dark']
            ) ?>
            <?php if (Yii::$app->user->isGuest): ?>
                <?= \yii\helpers\Html::a(
                    '<i class="bi bi-person-circle fs-4"></i>',
                    ['site/login'],
                    ['class' => 'text-decoration-none text-dark', 'title' => 'Iniciar Sesión']
                ) ?>
            <?php else: ?>
                <?= \yii\helpers\Html::a(
                    '<i class="bi bi-box-arrow-right fs-4"></i>',
                    ['site/logout'],
                    [
                        'class' => 'text-decoration-none text-dark',
                        'title' => 'Cerrar Sesión',
                        'data-method' => 'post'
                    ]
                ) ?>
            <?php endif; ?>
        </div>
    </div>
</footer>

<!-- Modal de Crear Categoría -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createCategoryModalLabel">Crear Nueva Categoría</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createCategoryForm">
                <div class="modal-body">
                    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                    
                    <div class="mb-3">
                        <label for="category-nombre" class="form-label">Nombre de la Categoría <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="category-nombre" name="nombre" required maxlength="100">
                        <div class="form-text">Máximo 100 caracteres</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category-descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="category-descripcion" name="descripcion" rows="3" maxlength="255" placeholder="Descripción opcional de la categoría"></textarea>
                        <div class="form-text">Máximo 255 caracteres (opcional)</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-2"></i>Crear Categoría
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de Registro -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registerModalLabel">Registrar Nueva Cuenta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="registerForm" action="<?= \yii\helpers\Url::to(['site/register']) ?>" method="post">
                <div class="modal-body">
                    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                    
                    <div class="mb-3">
                        <label for="register-nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="register-nombre" name="nombre" required maxlength="100">
                    </div>
                    
                    <div class="mb-3">
                        <label for="register-email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="register-email" name="email" required maxlength="100">
                    </div>
                    
                    <div class="mb-3">
                        <label for="register-password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="register-password" name="password" required minlength="6">
                    </div>
                    
                    <div class="mb-3">
                        <label for="register-password-confirm" class="form-label">Confirmar Contraseña</label>
                        <input type="password" class="form-control" id="register-password-confirm" name="password_confirm" required minlength="6">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Registrarse</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejo del modal de crear categoría
    const createCategoryForm = document.getElementById('createCategoryForm');
    const createCategoryModal = document.getElementById('createCategoryModal');
    
    if (createCategoryForm) {
        createCategoryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Deshabilitar botón y mostrar loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Creando...';
            
            // Preparar datos del formulario
            const formData = new FormData(this);
            
            // Enviar petición AJAX
            fetch('<?= \yii\helpers\Url::to(['categoria/create-ajax']) ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Cerrar modal
                    const modal = bootstrap.Modal.getInstance(createCategoryModal);
                    if (modal) {
                        modal.hide();
                    }
                    
                    // Limpiar formulario
                    createCategoryForm.reset();
                    
                    // Añadir nueva categoría con efecto de deslizamiento
                    addNewCategoryToGrid(data.categoria);
                    
                    // Mostrar mensaje de éxito
                    showSuccessMessage('Categoría creada exitosamente');
                } else {
                    showErrorMessage(data.message || 'Error al crear la categoría');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showErrorMessage('Error de conexión. Inténtalo de nuevo.');
            })
            .finally(() => {
                // Restaurar botón
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
    
    // Función para añadir nueva categoría al grid con efecto de deslizamiento
    function addNewCategoryToGrid(categoria) {
        let categoriesContainer = document.querySelector('.categoria-index .row.g-3');
        
        // Si no existe el contenedor (no hay categorías), crearlo
        if (!categoriesContainer) {
            const noCategoriesDiv = document.querySelector('.no-categories');
            if (noCategoriesDiv) {
                noCategoriesDiv.style.display = 'none';
            }
            
            const mainContainer = document.querySelector('.categoria-index .container-fluid');
            const adminActions = mainContainer.querySelector('.admin-actions');
            
            const newContainer = document.createElement('div');
            newContainer.className = 'row g-3';
            mainContainer.insertBefore(newContainer, adminActions);
            categoriesContainer = newContainer;
        }
        
        // Crear el HTML de la nueva categoría
        const newCategoryHtml = `
            <div class="col-12 col-md-6 col-lg-4 new-category" style="transform: translateY(-20px); opacity: 0;">
                <div class="category-card" onclick="window.location.href='<?= \yii\helpers\Url::to(['receta/index']) ?>?categoria_id=${categoria.id}'">
                    <div class="category-card-header">
                        <div class="category-card-left">
                            <i class="bi bi-bookmark-fill category-card-icon"></i>
                            <h3 class="category-card-title">
                                ${escapeHtml(categoria.nombre)}
                            </h3>
                        </div>
                        
                        <a href="<?= \yii\helpers\Url::to(['site/index']) ?>?categoria_id=${categoria.id}" 
                           class="category-card-button" 
                           onclick="event.stopPropagation();">
                            Ver recetas →
                        </a>
                    </div>
                    
                    <p class="category-card-description">
                        ${categoria.descripcion ? escapeHtml(categoria.descripcion) : 'Descubre deliciosas recetas de ' + escapeHtml(categoria.nombre)}
                    </p>
                </div>
            </div>
        `;
        
        // Añadir al contenedor
        categoriesContainer.insertAdjacentHTML('beforeend', newCategoryHtml);
        
        // Obtener el elemento recién añadido
        const newCategoryElement = categoriesContainer.querySelector('.new-category');
        
        // Animar la entrada
        setTimeout(() => {
            newCategoryElement.style.transition = 'transform 0.5s ease, opacity 0.5s ease';
            newCategoryElement.style.transform = 'translateY(0)';
            newCategoryElement.style.opacity = '1';
            
            // Remover la clase después de la animación
            setTimeout(() => {
                newCategoryElement.classList.remove('new-category');
            }, 500);
        }, 100);
    }
    
    // Función para escapar HTML
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }
    
    // Función para mostrar mensaje de éxito
    function showSuccessMessage(message) {
        const alertHtml = `
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        const container = document.querySelector('.categoria-index .container-fluid');
        if (container) {
            container.insertAdjacentHTML('afterbegin', alertHtml);
            
            // Auto-cerrar después de 3 segundos
            setTimeout(() => {
                const alert = container.querySelector('.alert-success');
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 3000);
        }
    }
    
    // Función para mostrar mensaje de error
    function showErrorMessage(message) {
        const alertHtml = `
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        const container = document.querySelector('.categoria-index .container-fluid');
        if (container) {
            container.insertAdjacentHTML('afterbegin', alertHtml);
        }
    }
    
    // Manejo del modal de registro
    const registerForm = document.getElementById('registerForm');
    const registerModal = document.getElementById('registerModal');
    
    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const password = document.getElementById('register-password').value;
        const passwordConfirm = document.getElementById('register-password-confirm').value;
        
        if (password !== passwordConfirm) {
            alert('Las contraseñas no coinciden');
            return;
        }
        
        // Enviar formulario por AJAX
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Registro exitoso. Ya puedes iniciar sesión.');
                // Usar Bootstrap 5 API
                const modal = bootstrap.Modal.getInstance(registerModal);
                if (modal) {
                    modal.hide();
                }
                registerForm.reset();
            } else {
                alert(data.message || 'Error en el registro');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error en el registro');
        });
    });
});
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
