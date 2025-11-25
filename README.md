# APIProductos - API de Gestión de Usuarios

Proyecto: **APIProductos** (Gestión de Usuarios con autenticación por token - Sanctum)

## Descripción
API REST para realizar operaciones CRUD sobre usuarios, autenticación por token con expiración (Sanctum),
y endpoints de estadísticas (usuarios por día, semana y mes).

## Contenido del proyecto
- Migraciones para la tabla `users`
- Model `User`
- Controllers: `AuthController` (register/login/logout/refresh), `UserController` (CRUD + stats)
- Routes: `routes/api.php`
- Seeder para crear usuarios de prueba
- `.env.example`

## Requisitos para ejecutar (local)
- PHP >= 8.1
- Composer
- MySQL (u otro driver soportado por Laravel)
- Laravel installer (opcional)

## Pasos para ejecutar
1. Descomprime el proyecto y entra en la carpeta:
   ```bash
   cd APIProductos_project
   ```

2. Instala dependencias:
   ```bash
   composer install
   ```

3. Copia el archivo de entorno y configúralo:
   ```bash
   cp .env.example .env
   # editar .env con tus credenciales de DB
   ```

4. Genera la APP_KEY:
   ```bash
   php artisan key:generate
   ```

5. Ejecuta migraciones y seeders:
   ```bash
   php artisan migrate --seed
   ```

6. Inicia el servidor:
   ```bash
   php artisan serve
   ```

7. Endpoints principales (API):
   - POST  /api/register  -> Registro de usuario
   - POST  /api/login     -> Login (genera token)
   - POST  /api/logout    -> Logout (revoca token)
   - GET   /api/users     -> Listar usuarios (protegido)
   - GET   /api/users/{id} -> Ver usuario (protegido)
   - PUT   /api/users/{id} -> Actualizar usuario (protegido)
   - DELETE /api/users/{id} -> Eliminar usuario (protegido)
   - GET   /api/users/stats/day   -> Usuarios por día (protegido)
   - GET   /api/users/stats/week  -> Usuarios últimos 7 días (protegido)
   - GET   /api/users/stats/month -> Usuarios por mes (protegido)

## Token expiration (Sanctum)
En `config/sanctum.php` debes poner:
```php
'expiration' => 5, // minutos
```

## Subir a GitHub (si ya creaste el repo remoto)
1. Inicializar git (si aún no lo has hecho):
```bash
git init
git add .
git commit -m "Initial commit - APIProductos"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/NOMBRE_REPO.git
git push -u origin main
```

> Si quieres que prepare el push por ti, proporciona la URL del repositorio remoto o tu usuario y nombre del repo.

## Notas
- Este es un esqueleto listo para ser completado y ejecutado localmente.
- Incluye comentarios en los controladores para entender cada consulta y endpoint.
