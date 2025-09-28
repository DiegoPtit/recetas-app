# Recetas App

**Recetas App** es una aplicación web completa para gestión y compartir recetas de cocina, desarrollada con el framework Yii2 de PHP. Es un blog culinario o plataforma social de recetas donde los usuarios pueden crear, editar y compartir sus recetas favoritas.

## Características Principales

### Sistema de Usuarios
- Registro y autenticación de usuarios
- Integración con Google para login social (OAuth)
- Roles de usuario (administrador/usuario regular)
- Cada usuario puede gestionar sus propias recetas

### Gestión de Recetas
- Crear, editar y eliminar recetas con título, descripción e imagen
- Organización por categorías (postres, platos principales, etc.)
- Sistema de ingredientes con autocompletado para evitar duplicados
- Pasos de preparación ordenados e instrucciones detalladas
- Subida de imágenes con validaciones de tamaño y formato

### Funcionalidades de Búsqueda y Navegación
- Búsqueda de recetas por título
- Exploración por categorías
- Autocompletado AJAX para ingredientes
- Interfaz responsive con Bootstrap 5

### Características Técnicas
- Formularios dinámicos con JavaScript para agregar ingredientes/pasos
- Relaciones de base de datos bien estructuradas
- Eliminación en cascada para mantener integridad de datos
- Cards visuales para mostrar recetas
- Diseño moderno y responsive

DIRECTORY STRUCTURE
-------------------

      assets/             contains assets definition
      commands/           contains console commands (controllers)
      config/             contains application configurations
      controllers/        contains Web controller classes
      mail/               contains view files for e-mails
      models/             contains model classes
      runtime/            contains files generated during runtime
      tests/              contains various tests for the basic application
      vendor/             contains dependent 3rd-party packages
      views/              contains view files for the Web application
      web/                contains the entry script and Web resources



## Requisitos del Sistema

- PHP 7.4 o superior
- MySQL 5.7 o superior (o MariaDB equivalente)
- Composer para gestión de dependencias
- Servidor web (Apache/Nginx) o Docker

## Instalación

### Opción 1: Instalación Manual

1. **Clonar o descargar el proyecto**
   ```bash
   git clone [URL_DEL_REPOSITORIO] recetas-app
   cd recetas-app
   ```

2. **Instalar dependencias con Composer**
   ```bash
   composer install
   ```

3. **Configurar la base de datos**
   - Crear una base de datos MySQL llamada `recetas-app`
   - Editar el archivo `config/db.php` con los datos de tu base de datos:
   ```php
   return [
       'class' => 'yii\db\Connection',
       'dsn' => 'mysql:host=localhost;dbname=recetas-app',
       'username' => 'tu_usuario',
       'password' => 'tu_contraseña',
       'charset' => 'utf8',
   ];
   ```

4. **Configurar permisos de directorios**
   ```bash
   chmod 777 runtime/
   chmod 777 web/assets/
   chmod 777 web/uploads/
   ```

5. **Ejecutar migraciones de base de datos** (si las tienes)
   ```bash
   php yii migrate
   ```

6. **Acceder a la aplicación**
   - Configurar tu servidor web para apuntar al directorio `web/`
   - Acceder via: `http://localhost/recetas-app/web/`


### Opción 2: Instalación con Docker

1. **Instalar dependencias**
   ```bash
   docker-compose run --rm php composer install
   ```

2. **Iniciar los contenedores**
   ```bash
   docker-compose up -d
   ```

3. **Acceder a la aplicación**
   ```
   http://127.0.0.1:8000
   ```

**Notas sobre Docker:**
- Versión mínima requerida de Docker: `17.04`
- La configuración utiliza volúmenes para cachés de composer
- La base de datos se configura automáticamente en el contenedor

## Configuración Adicional

### Configuración de Google OAuth (Opcional)

Para habilitar el login con Google, edita el archivo `config/web.php` y agrega:

```php
'authClientCollection' => [
    'class' => 'yii\authclient\Collection',
    'clients' => [
        'google' => [
            'class' => 'yii\authclient\clients\Google',
            'clientId' => 'tu_google_client_id',
            'clientSecret' => 'tu_google_client_secret',
        ],
    ],
],
```

### Estructura de Base de Datos

La aplicación utiliza las siguientes tablas principales:
- `usuario` - Información de usuarios y autenticación
- `categoria` - Categorías de recetas
- `receta` - Recetas principales con metadatos
- `ingrediente` - Catálogo de ingredientes
- `receta_ingrediente` - Relación many-to-many entre recetas e ingredientes
- `paso` - Pasos de preparación de cada receta


## Uso de la Aplicación

### Funcionalidades Principales

1. **Registro e Inicio de Sesión**
   - Crear cuenta nueva con email y contraseña
   - Iniciar sesión con credenciales o cuenta de Google
   - Gestión de perfil de usuario

2. **Gestión de Recetas**
   - Crear nuevas recetas con título, descripción e imagen
   - Agregar ingredientes con cantidades específicas
   - Definir pasos de preparación ordenados
   - Categorizar recetas (postres, platos principales, etc.)
   - Editar y eliminar recetas propias

3. **Exploración y Búsqueda**
   - Navegar por todas las recetas disponibles
   - Filtrar por categorías
   - Buscar recetas por título
   - Ver detalles completos de cada receta

### Testing (Opcional)

La aplicación incluye pruebas desarrolladas con Codeception. Para ejecutar las pruebas:

```bash
# Ejecutar todas las pruebas
vendor/bin/codecept run

# Ejecutar solo pruebas unitarias
vendor/bin/codecept run unit

# Ejecutar pruebas funcionales
vendor/bin/codecept run functional
```

## Desarrollo y Contribución

### Estructura del Proyecto

- `controllers/` - Controladores web (RecetaController, CategoriaController, etc.)
- `models/` - Modelos de datos (Receta, Usuario, Categoria, etc.)
- `views/` - Vistas y templates de la interfaz
- `web/` - Punto de entrada y recursos web (CSS, JS, imágenes)
- `config/` - Archivos de configuración de la aplicación

### Tecnologías Utilizadas

- **Backend**: PHP 7.4+ con framework Yii2
- **Frontend**: Bootstrap 5, JavaScript/jQuery
- **Base de Datos**: MySQL con Active Record ORM
- **Autenticación**: Yii2 Auth + Google OAuth2
- **Testing**: Codeception Framework
