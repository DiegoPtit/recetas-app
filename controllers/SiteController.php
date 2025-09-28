<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Receta;
use app\models\Usuario;
use app\models\Categoria;
use yii\authclient\ClientInterface;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
            'auth' => [
                'class' => 'yii\authclient\AuthAction',
                'successCallback' => [$this, 'onAuthSuccess'],
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @param int|null $categoria_id ID de la categoría para filtrar recetas
     * @return string
     */
    public function actionIndex($categoria_id = null)
    {
        $query = Receta::find()->with(['usuario', 'categoria']);
        
        // Variables para la vista
        $categoriaActual = null;
        $titulo = 'Nuestras Recetas';
        $subtitulo = 'Descubre deliciosas recetas de nuestra comunidad culinaria';
        
        // Si se especifica una categoría, filtrar por ella
        if ($categoria_id !== null) {
            $categoriaActual = Categoria::findOne($categoria_id);
            
            if ($categoriaActual !== null) {
                $query->andWhere(['categoria_id' => $categoria_id]);
                $titulo = 'Recetas de ' . $categoriaActual->nombre;
                $subtitulo = !empty($categoriaActual->descripcion) 
                    ? $categoriaActual->descripcion 
                    : 'Explora todas las recetas de la categoría ' . $categoriaActual->nombre;
            }
        }
        
        $recetas = $query->orderBy(['id' => SORT_DESC])->all();
        
        return $this->render('index', [
            'recetas' => $recetas,
            'categoriaActual' => $categoriaActual,
            'titulo' => $titulo,
            'subtitulo' => $subtitulo,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Register action.
     *
     * @return Response
     */
    public function actionRegister()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Método no permitido'];
        }
        
        $nombre = Yii::$app->request->post('nombre');
        $email = Yii::$app->request->post('email');
        $password = Yii::$app->request->post('password');
        $passwordConfirm = Yii::$app->request->post('password_confirm');
        
        // Validaciones básicas
        if (empty($nombre) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Todos los campos son obligatorios'];
        }
        
        if ($password !== $passwordConfirm) {
            return ['success' => false, 'message' => 'Las contraseñas no coinciden'];
        }
        
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres'];
        }
        
        // Verificar si el email ya existe
        if (Usuario::findByUsername($email)) {
            return ['success' => false, 'message' => 'Este correo electrónico ya está registrado'];
        }
        
        // Crear nuevo usuario
        $usuario = new Usuario();
        $usuario->nombre = $nombre;
        $usuario->email = $email;
        $usuario->setPassword($password);
        $usuario->generateAuthKey();
        $usuario->generateAccessToken();
        $usuario->created_at = date('Y-m-d H:i:s');
        
        if ($usuario->save()) {
            return ['success' => true, 'message' => 'Usuario registrado exitosamente'];
        } else {
            $errors = $usuario->getFirstErrors();
            $errorMessage = implode(', ', $errors);
            return ['success' => false, 'message' => 'Error al registrar usuario: ' . $errorMessage];
        }
    }

    /**
     * OAuth success callback.
     * @param ClientInterface $client
     * @return \yii\web\Response
     */
    public function onAuthSuccess($client)
    {
        $attributes = $client->getUserAttributes();
        
        // Buscar usuario existente por Google ID
        $usuario = Usuario::find()->where(['google_id' => $attributes['id']])->one();
        
        if ($usuario) {
            // Usuario existente, actualizar access token y hacer login
            $usuario->google_access_token = $client->getAccessToken()->getToken();
            $usuario->save(false);
            Yii::$app->user->login($usuario, 3600 * 24 * 30); // Login por 30 días
        } else {
            // Buscar por email para vincular cuenta existente
            $usuario = Usuario::findByUsername($attributes['email']);
            
            if ($usuario) {
                // Vincular cuenta existente con Google
                $usuario->google_id = $attributes['id'];
                $usuario->google_access_token = $client->getAccessToken()->getToken();
                $usuario->save(false);
                Yii::$app->user->login($usuario, 3600 * 24 * 30);
            } else {
                // Crear nuevo usuario
                $usuario = new Usuario();
                $usuario->nombre = $attributes['given_name'] . ' ' . $attributes['family_name'];
                $usuario->email = $attributes['email'];
                $usuario->google_id = $attributes['id'];
                $usuario->google_access_token = $client->getAccessToken()->getToken();
                $usuario->generateAuthKey();
                $usuario->generateAccessToken();
                $usuario->created_at = date('Y-m-d H:i:s');
                $usuario->isadmon = 0;
                
                // Generar password hash temporal (requerido por el modelo)
                $usuario->setPassword(Yii::$app->security->generateRandomString(12));
                
                if ($usuario->save()) {
                    Yii::$app->user->login($usuario, 3600 * 24 * 30);
                    Yii::$app->session->setFlash('success', '¡Bienvenido! Tu cuenta ha sido creada exitosamente.');
                } else {
                    Yii::$app->session->setFlash('error', 'Error al crear la cuenta. Por favor, intenta de nuevo.');
                    return $this->redirect(['site/login']);
                }
            }
        }
        
        return $this->goBack();
    }
}
