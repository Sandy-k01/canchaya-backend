# CanchaYa, backend: cambios del proyecto final

## Qué se agregó (observaciones del docente)
1. **Buscador de reservas**: `GET /api/reservas` acepta `fecha` o `desde`/`hasta`, `deporte` (tipo de cancha), `cancha_id`, `estado` y, para el administrador, `cliente` (nombre o correo).
2. **Reportes por rango de fechas**: `GET /api/reservas` (detalle) y `GET /api/reportes/ocupacion` aceptan rango, tipo de cancha y cancha. El PDF se genera en el frontend.
3. **Motivo al cancelar**: `POST /api/reservas/{id}/cancelar` exige `motivo` (mínimo 3 caracteres) al cliente y al administrador. La reserva muestra quién canceló y por qué.
4. **El administrador reserva**: `POST /api/reservas` recibe `user_id` cuando reserva el administrador (el cliente que hace la reserva). Se aplican las mismas reglas. Nuevo `GET /api/clientes?buscar=` para elegir al cliente.
5. **Imágenes de las canchas**: las canchas tienen `ambiente` (aire_libre o cubierta), `descripcion` e `imagen`. Fútbol 1, Básquet 1 y Tenis 1 son al aire libre; Fútbol 2, Básquet 2 y Tenis 2 son cubiertas (de salón).

## Seguridad: contraseñas fuera del código
- El seeder ya **no tiene contraseñas**. Las lee de `SEED_ADMIN_PASSWORD` y `SEED_CLIENT_PASSWORD` (archivo `.env`, que no se sube). Si no existen, genera contraseñas al azar y las muestra en la consola.
- `.env.example` incluye esas dos variables **vacías**.

## Cómo aplicarlo
1. Copia de seguridad de la carpeta `canchaya`.
2. Descomprime este zip sobre `canchaya` (reemplaza los archivos del mismo nombre).
3. En tu `.env` (no en `.env.example`) agrega dos líneas con contraseñas nuevas que elijas tú:
   ```
   SEED_ADMIN_PASSWORD=...
   SEED_CLIENT_PASSWORD=...
   ```
4. En la carpeta del backend:
   ```
   php artisan migrate
   php artisan migrate:fresh --seed
   php artisan serve
   ```
   `migrate` agrega las columnas nuevas de las canchas. `migrate:fresh --seed` deja los datos de demostración con las contraseñas de tu `.env` (borra todo lo anterior).

## Prueba rápida
1. Entra como cliente: en **Mis reservas** cancela una; el motivo es obligatorio.
2. Entra como administrador: en **Disponibilidad** toca una hora libre, elige un cliente y confirma.
3. En **Reservas** busca por cliente y por rango de fechas, y exporta el PDF.
4. En **Canchas** revisa que cada una muestre su imagen y si es al aire libre o cubierta.
