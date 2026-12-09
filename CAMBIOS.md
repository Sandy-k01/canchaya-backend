# CanchaYa, backend: cambios de la entrega final

## Qué se agregó
- **Reservas** (RF-08, RF-09, RF-10, RF-11): reservar, ver mis reservas, cancelar, y ver las reservas de un día (administrador).
- **Disponibilidad** (RF-07): `GET /api/disponibilidad?fecha=AAAA-MM-DD` entrega, hora por hora, qué está libre u ocupado.
- **Canchas**: crear, editar y cambiar el estado (activa, mantenimiento, inactiva) y definir el horario semanal.
- **Reporte de ocupación** (RF-12): `GET /api/reportes/ocupacion?desde=&hasta=`.
- **Reglas de negocio** en un solo lugar: `app/Support/Reglas.php` (solapes, horarios, cancelación a 2 horas, monto).

## Endpoints
| Método | Ruta | Quién |
|---|---|---|
| GET | /api/canchas, /api/canchas/{id} | todos |
| POST, PUT | /api/canchas, /api/canchas/{id} | administrador |
| PUT | /api/canchas/{id}/horarios | administrador |
| GET | /api/disponibilidad | todos |
| GET | /api/reservas | cliente: las suyas; administrador: las de un día (`?fecha=`) |
| POST | /api/reservas | cliente |
| POST | /api/reservas/{id}/cancelar | cliente (suyas, hasta 2 h antes); administrador (hasta el inicio, con motivo) |
| GET | /api/reportes/ocupacion | administrador |

## Reglas implementadas
RN-04 nombre único y precio mayor que 0 · RN-05 horario por cancha y día · RN-06 reservas de 1 o 2 horas en hora exacta ·
RN-07 sin solapes (con bloqueo de la cancha y el índice único como respaldo) · RN-08 solo canchas activas ·
RN-09 no reservar en el pasado · RN-10 máximo 3 reservas próximas por cliente · RN-11 cancelación (cliente 2 h antes, administrador hasta el inicio) ·
RN-12 monto = precio por hora x horas · RN-13 y RN-15 no se cambia estado u horario si hay reservas futuras afectadas ·
RN-14 el cliente solo ve y cancela las suyas · RN-17 solo el administrador gestiona · RN-18 se guarda quién canceló, cuándo y por qué.
La hora de referencia es la de La Paz (`America/La_Paz`).

## Cómo aplicarlo
1. Haz una copia de tu carpeta `canchaya`.
2. Descomprime este zip **sobre** la carpeta `canchaya` (reemplaza los archivos del mismo nombre).
3. En la carpeta del backend:
   ```
   php artisan migrate
   php artisan db:seed
   php artisan serve
   ```
   `migrate` solo agrega tablas y columnas; no borra tus datos. `db:seed` carga las 6 canchas con sus horarios, 3 clientes y reservas de ejemplo.
   Para empezar de cero (borra todo): `php artisan migrate:fresh --seed`.
4. Cuentas de práctica: `admin@canchaya.com` / `admin12345` y `ana@correo.com` / `cliente12345`.

## Prueba rápida (para confirmar que todo corre en tu equipo)
1. Entra como Ana, reserva Fútbol 1 de 19:00 a 21:00 de mañana: debe confirmarse por Bs 240.
2. Intenta reservar Fútbol 1 a las 20:00 de ese día: debe rechazarse por solape.
3. Reserva hasta llegar a 3 reservas próximas; la cuarta debe rechazarse.
4. Cancela una reserva: debe quedar libre en el tablero.
5. Como administrador, cancela una reserva con motivo y abre Ocupación: debe verse el porcentaje por cancha.
