<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\authclient\widgets\AuthChoice;

$this->title = 'Iniciar Sesión';
?>
<div class="site-login">
    <h1><?= Html::encode($this->title) ?></h1>
    <div class="row">
        <div class="col-lg-5">

            <?php $form = ActiveForm::begin([
                'id' => 'login-form',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'col-lg-1 col-form-label mr-lg-3'],
                    'inputOptions' => ['class' => 'col-lg-3 form-control'],
                    'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
                ],
            ]); ?>

            <?= $form->field($model, 'username')->textInput(['autofocus' => true])->label('Nombre de usuario') ?>

            <?= $form->field($model, 'password')->passwordInput()->label('Contraseña') ?>

            <?= $form->field($model, 'rememberMe')->checkbox([
                'template' => "<div class=\"custom-control custom-checkbox\">{input} {label}</div>\n<div class=\"col-lg-8\">{error}</div>",
            ])->label('Recordarme') ?>

            <div class="form-group">
                <div>
                    <?= Html::submitButton('Iniciar Sesión', ['class' => 'btn btn-primary w-100', 'name' => 'login-button']) ?>
                </div>
            </div>

            <div class="form-group mt-3">
                <div>
                    <?= Html::button('Registrarse', [
                        'class' => 'btn btn-outline-danger w-100', 
                        'data-bs-toggle' => 'modal',
                        'data-bs-target' => '#registerModal'
                    ]) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>

            <!-- Separador -->
            <div class="text-center my-3">
                <span class="text-muted">o</span>
            </div>

            <!-- Botón de Google Login -->
            <div class="form-group">
                <?= Html::a(
                    '<svg width="18" height="18" viewBox="0 0 18 18" style="margin-right: 8px;">
                        <path fill="#4285F4" d="M16.51 8H8.98v3h4.3c-.18 1-.74 1.48-1.6 2.04v2.01h2.6a7.8 7.8 0 0 0 2.38-5.88c0-.57-.05-.66-.15-1.18z"/>
                        <path fill="#34A853" d="M8.98 17c2.16 0 3.97-.72 5.3-1.94l-2.6-2.04a4.8 4.8 0 0 1-2.7.75 4.8 4.8 0 0 1-4.52-3.36H1.83v2.07A8 8 0 0 0 8.98 17z"/>
                        <path fill="#FBBC05" d="M4.46 10.41a4.8 4.8 0 0 1-.25-1.41c0-.49.09-.97.25-1.41V5.52H1.83a8 8 0 0 0 0 7.18l2.63-2.29z"/>
                        <path fill="#EA4335" d="M8.98 3.58c1.32 0 2.5.45 3.44 1.35l2.54-2.54A8 8 0 0 0 8.98 1a8 8 0 0 0-7.15 4.42l2.63 2.29c.68-2.02 2.62-3.58 4.52-3.58z"/>
                    </svg>Continuar con Google',
                    ['site/auth', 'authclient' => 'google'],
                    [
                        'class' => 'btn btn-danger w-100 d-flex align-items-center justify-content-center',
                        'style' => 'background-color: #db4437; border-color: #db4437; color: white; text-decoration: none;',
                        'title' => 'Iniciar sesión con Google'
                    ]
                ) ?>
            </div>

        </div>
    </div>
</div>
