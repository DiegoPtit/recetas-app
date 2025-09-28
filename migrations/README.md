# Migraciones de Base de Datos - Recetas App

Este directorio contiene las migraciones necesarias para crear la base de datos de la aplicación de recetas desde cero.

## Orden de Ejecución

Las migraciones están numeradas para ejecutarse en el orden correcto de dependencias:

1. **m241001_000001_create_usuario_table.php** - Tabla de usuarios
2. **m241001_000002_create_categoria_table.php** - Tabla de categorías
3. **m241001_000003_create_ingrediente_table.php** - Tabla de ingredientes
4. **m241001_000004_create_receta_table.php** - Tabla de recetas (depende de usuario y categoria)
5. **m241001_000005_create_receta_ingrediente_table.php** - Tabla pivot receta-ingrediente
6. **m241001_000006_create_paso_table.php** - Tabla de pasos de recetas

## Estructura de Tablas

### usuario
- `id` (PK)
- `nombre` (VARCHAR 100, NOT NULL)
- `email` (VARCHAR 100, NOT NULL, UNIQUE)
- `password_hash` (VARCHAR 255, NOT NULL)
- `authKey` (VARCHAR 255, NOT NULL)
- `accessToken` (VARCHAR 255, NOT NULL)
- `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
- `isadmon` (INT, DEFAULT 0)
- `google_id` (VARCHAR 50, NULL, UNIQUE)
- `google_access_token` (VARCHAR 255, NULL)

### categoria
- `id` (PK)
- `nombre` (VARCHAR 100, NOT NULL, UNIQUE)
- `descripcion` (VARCHAR 255, NULL)

### ingrediente
- `id` (PK)
- `nombre` (VARCHAR 100, NOT NULL, UNIQUE)

### receta
- `id` (PK)
- `usuario_id` (FK → usuario.id)
- `categoria_id` (FK → categoria.id)
- `titulo` (VARCHAR 255, NOT NULL)
- `descripcion` (TEXT, NULL)
- `imagen` (VARCHAR 255, NULL)
- `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)

### receta_ingrediente
- `receta_id` (FK → receta.id, parte de PK compuesta)
- `ingrediente_id` (FK → ingrediente.id, parte de PK compuesta)
- `cantidad` (VARCHAR 50, NULL)

### paso
- `id` (PK)
- `receta_id` (FK → receta.id)
- `numero` (INT, NOT NULL)
- `descripcion` (TEXT, NOT NULL)

## Cómo Ejecutar las Migraciones

Para ejecutar todas las migraciones y crear la base de datos:

```bash
# Desde el directorio raíz del proyecto
php yii migrate

# O si usas el archivo batch en Windows
yii.bat migrate
```

Para hacer rollback de todas las migraciones:

```bash
php yii migrate/down all
```

Para hacer rollback de una migración específica:

```bash
php yii migrate/down 1
```

## Características Importantes

- **Foreign Keys**: Se utilizan claves foráneas con `CASCADE` para mantener la integridad referencial
- **Indexes**: Se crean índices para optimizar las consultas frecuentes
- **Unique Constraints**: Se implementan restricciones únicas donde corresponde
- **Timestamps**: Las tablas principales incluyen campos de timestamp para auditoría

## Notas

- Las migraciones excluyen las tablas para los modelos `ContactForm` y `User` como se solicitó
- Se incluyen tanto métodos `safeUp()` como `safeDown()` para poder hacer rollback si es necesario
- Los nombres de las tablas usan el patrón `{{%tabla}}` de Yii2 para permitir prefijos de tabla configurables
