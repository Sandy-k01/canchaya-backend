# 04 — Backend y Frontend de CanchaYa

> **Backend:** se sigue la guía *02_MVC_Backend* **hasta la página 12** (instalación, proyecto Laravel, PostgreSQL, migraciones y `php artisan serve`). AdminLTE (págs. 13+) queda fuera.
> **Frontend:** se sigue *02_MVC_Frontend* (Quasar Admin).
> Orden: **PRD → HU → MVC → Backend → Frontend.**

---

# PARTE A — BACKEND (Laravel + PostgreSQL)

## A.1 Herramientas (guía págs. 1-3)
| Herramienta | Verificación |
|---|---|
| XAMPP (solo Apache y PHP) | `php -v` (necesitas 8.2+ para Laravel 12) |
| PostgreSQL + pgAdmin | abrir pgAdmin y conectar al servidor |
| Composer | `composer --version` |
| Node.js LTS | `node -v` |
| VS Code + *Laravel Extension Pack* + *PHP Intelephense* | extensiones instaladas |

## A.2 Crear el proyecto (págs. 3-6)
> Hoy `laravel new` instala Laravel 13 (exige PHP 8.3+). XAMPP trae PHP 8.2, así que se fija Laravel 12:
```powershell
cd C:\Proyectos
composer create-project laravel/laravel:^12.0 canchaya
cd canchaya
npm install
npm run build
php artisan serve      # http://localhost:8000
```
Sin starter kit (equivale a *none* de la guía). Por defecto usa SQLite; en A.3 se cambia a PostgreSQL.

## A.3 Conectar a PostgreSQL (págs. 7-9)
1. **pgAdmin** → Databases → Create → Database → nombre `db_canchaya`.
2. **XAMPP** → Config → `php.ini` → quitar el `;` de `extension=pgsql` y `extension=pdo_pgsql` → guardar → reiniciar Apache.
3. Editar `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=db_canchaya
DB_USERNAME=postgres
DB_PASSWORD=tu_clave_de_postgres
```
Errores comunes: `could not find driver` (extensiones o Apache sin reiniciar) y `Connection refused` (puerto 5432 / PostgreSQL apagado).

## A.4 Migrar y comprobar (págs. 9-12)
```powershell
php artisan migrate
```
Se crean `users`, `cache`, `jobs`, `sessions`, etc. (Tables 9 en pgAdmin). Luego `php artisan serve` muestra la pantalla de bienvenida de Laravel.

## A.5 Aplicar el diseño MVC del proyecto
Usar el documento **03_MVC_CanchaYa.md**:
```powershell
php artisan make:migration add_rol_telefono_to_users_table --table=users
php artisan make:migration create_canchas_table
php artisan make:migration create_reservas_table
php artisan make:model Cancha
php artisan make:model Reserva
php artisan make:controller CanchaController --resource
php artisan make:controller ReservaController
php artisan make:controller DisponibilidadController
php artisan migrate
```
Pegar el contenido de las migraciones, modelos, controlador y rutas del documento 03, y verificar las tablas `canchas` y `reservas` en pgAdmin.

## A.6 Datos de prueba (opcional)
`php artisan make:seeder DatabaseSeeder` ya existe; en `database/seeders/DatabaseSeeder.php`:
```php
use App\Models\{User, Cancha};
use Illuminate\Support\Facades\Hash;

public function run(): void
{
    User::create(['name'=>'Administrador','email'=>'admin@canchaya.com','rol'=>'admin','password'=>Hash::make('CAMBIAR_CLAVE_ADMIN')]);
    Cancha::create(['nombre'=>'Cancha 1','deporte'=>'Fútbol','precio_hora'=>120,'estado'=>'activa']);
    Cancha::create(['nombre'=>'Cancha 2','deporte'=>'Básquet','precio_hora'=>90,'estado'=>'activa']);
}
```
Ejecutar `php artisan db:seed`. Cambia la clave del administrador antes de cualquier uso real.

## A.7 API de autenticación (login) con Laravel Sanctum
Requisito del docente: frontend en Quasar con login conectado al backend.
```powershell
php artisan install:api                    # instala Sanctum, crea routes/api.php y la tabla de tokens
php artisan make:controller Api/CanchaController
```
Archivos del paquete `CanchaYa_Backend_Frontend_Login.zip` (carpeta `backend`): `app/Models/User.php` (trait `HasApiTokens`), `app/Http/Controllers/Api/AuthController.php`, `app/Http/Controllers/Api/CanchaController.php` y `routes/api.php`.
Rutas: `POST /api/register`, `POST /api/login` (límite 5 intentos/min, BR-011), y bajo `auth:sanctum`: `GET /api/me`, `POST /api/logout`, `GET /api/canchas`.
Verificación: `php artisan route:list --path=api` debe mostrar 5 rutas.

---

# PARTE B — FRONTEND (Quasar Admin)

## B.1 Preparación (guía págs. 1-4)
```powershell
node -v          # requiere >= 22.12
git --version
mkdir C:\Proyectos ; cd C:\Proyectos
git clone https://github.com/pratik227/quasar-admin.git
cd quasar-admin
git checkout next      # MUY IMPORTANTE: usar la rama next
git branch             # debe mostrar * next
npm install            # no hace falta instalar Quasar CLI global
npm run dev            # http://localhost:9000
```
Para producción: `npm run build` (genera `dist/`).

## B.2 Convertir la plantilla en CanchaYa
La plantilla ya trae Login, Dashboard, Mail, Lock Screen y Pricing. Adaptar:

| Pantalla de la plantilla | Pantalla de CanchaYa | HU |
|---|---|---|
| Login | Inicio de sesión | HU-002 |
| (nueva) | Registro de cliente | HU-001 |
| Dashboard | Resumen: reservas de hoy, canchas activas | HU-009 |
| (nueva, tabla) | Canchas (listado + formulario) | HU-003, HU-004 |
| (nueva) | Disponibilidad por fecha | HU-005, HU-006 |
| (nueva, tabla) | Mis reservas / Reservas del día | HU-007, HU-008, HU-009 |

Menú lateral sugerido por rol:
- **Administrador:** Dashboard · Canchas · Reservas del día
- **Cliente:** Disponibilidad · Mis reservas

## B.3 Login conectado a Laravel (implementado)
Del paquete `CanchaYa_Backend_Frontend_Login.zip` se copia la carpeta `frontend/src` sobre `C:\Proyectos\quasar-admin\src`:
`utils/api.js` (peticiones con token), `stores/auth.js` (sesión), `pages/Login-1.vue` (login real), `pages/Canchas.vue` (lista desde la API), `router/routes.js` y `router/index.js` (rutas protegidas) y `layouts/MainLayout.vue` (menú Canchas y Cerrar sesión).
Prueba: encender `php artisan serve` y `npm run dev`, abrir `http://localhost:9000` e ingresar con `admin@canchaya.com` / `CAMBIAR_CLAVE_ADMIN`.
Estado: login, rutas protegidas, cierre de sesión y lista de canchas implementados; registro en pantalla, gestión de canchas y reservas, pendientes.

---

# Checklist de entrega
- [ ] `01_PRD_CanchaYa.md`
- [ ] 9 archivos `HU-XXX-*.md` en `docs/historias-usuario/`
- [ ] `03_MVC_CanchaYa.md`
- [ ] Proyecto Laravel con migraciones aplicadas en PostgreSQL
- [ ] Quasar Admin con login funcionando en `localhost:9000`
- [ ] API de autenticación (Sanctum) con 5 rutas en `php artisan route:list --path=api`
