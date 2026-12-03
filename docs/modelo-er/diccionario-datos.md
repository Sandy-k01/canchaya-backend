# Diccionario de datos — CanchaYa

Motor: **PostgreSQL** (scripts probados en 16.2; destino del proyecto: 18). Convenciones Laravel: tablas en plural `snake_case`, clave primaria `id`, claves foráneas `{tabla_singular}_id`, `created_at` / `updated_at`.

Los tipos, longitudes y nulabilidad de este documento se compararon automáticamente con la base creada por `database/schema.sql`; coinciden las 54 columnas.

## Tablas

| Tabla | Tipo | Descripción |
|---|---|---|
| `roles` | Catálogo | Catálogo de roles de usuario (administrador, cliente). |
| `deportes` | Catálogo | Catálogo de deportes que se practican en el complejo (fútbol, básquet, tenis). |
| `users` | Principal | Usuarios del sistema: administradores y clientes (tabla estándar de Laravel). |
| `canchas` | Principal | Canchas del complejo. Cada cancha pertenece a un solo deporte; no se eliminan, se inactivan (RN-13). |
| `horarios_cancha` | Dependiente | Horario de atención de cada cancha por día de la semana. Sin fila para un día = cancha cerrada ese día (RN-05). |
| `reservas` | Principal | Reservas de canchas hechas por los clientes. Guarda el monto vigente al reservar. |

## `roles`

Catálogo de roles de usuario (administrador, cliente).

| Campo | Tipo | Longitud | Nulable | Restricciones | Descripción |
|---|---|---|---|---|---|
| `id` 🔑 | BIGINT | - | No | PK, IDENTITY | Identificador único (identidad autogenerada) |
| `nombre` | VARCHAR | 30 | No | UNIQUE | Nombre del rol |
| `descripcion` | VARCHAR | 150 | Sí | - | Descripción de las funciones del rol |
| `created_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de creación del registro |
| `updated_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de la última actualización |

## `deportes`

Catálogo de deportes que se practican en el complejo (fútbol, básquet, tenis).

| Campo | Tipo | Longitud | Nulable | Restricciones | Descripción |
|---|---|---|---|---|---|
| `id` 🔑 | BIGINT | - | No | PK, IDENTITY | Identificador único (identidad autogenerada) |
| `nombre` | VARCHAR | 50 | No | UNIQUE | Nombre del deporte |
| `descripcion` | VARCHAR | 200 | Sí | - | Descripción breve del deporte y su cancha |
| `estado` | VARCHAR | 10 | No | CHECK IN ('activo','inactivo'); DEFAULT 'activo' | Estado del deporte |
| `created_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de creación del registro |
| `updated_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de la última actualización |

## `users`

Usuarios del sistema: administradores y clientes (tabla estándar de Laravel).

| Campo | Tipo | Longitud | Nulable | Restricciones | Descripción |
|---|---|---|---|---|---|
| `id` 🔑 | BIGINT | - | No | PK, IDENTITY | Identificador único (identidad autogenerada) |
| `nombre` | VARCHAR | 100 | No | - | Nombre completo |
| `email` | VARCHAR | 150 | No | UNIQUE; CHECK formato de correo | Correo electrónico (RN-01) |
| `telefono` | VARCHAR | 20 | Sí | - | Teléfono de contacto |
| `password` | VARCHAR | 255 | No | - | Hash bcrypt de la contraseña; nunca texto plano (RN-02) |
| `rol_id` | BIGINT | - | No | FK → roles.id (RESTRICT) | Rol del usuario |
| `estado` | VARCHAR | 10 | No | CHECK IN ('activo','inactivo'); DEFAULT 'activo' | Un usuario inactivo no puede iniciar sesión (RN-16) |
| `remember_token` | VARCHAR | 100 | Sí | - | Token de sesión recordada (Laravel) |
| `created_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de creación del registro |
| `updated_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de la última actualización |

## `canchas`

Canchas del complejo. Cada cancha pertenece a un solo deporte; no se eliminan, se inactivan (RN-13).

| Campo | Tipo | Longitud | Nulable | Restricciones | Descripción |
|---|---|---|---|---|---|
| `id` 🔑 | BIGINT | - | No | PK, IDENTITY | Identificador único (identidad autogenerada) |
| `nombre` | VARCHAR | 60 | No | UNIQUE | Nombre de la cancha (ej. Fútbol 1) |
| `deporte_id` | BIGINT | - | No | FK → deportes.id (RESTRICT) | Deporte que se practica en la cancha |
| `superficie` | VARCHAR | 40 | No | - | Tipo de superficie (césped sintético, cemento pulido, arcilla) |
| `capacidad_jugadores` | SMALLINT | - | No | CHECK > 0 | Cantidad máxima de jugadores |
| `precio_hora` | NUMERIC | 8,2 | No | CHECK > 0 | Precio por hora en Bs (RN-04, RN-12) |
| `estado` | VARCHAR | 15 | No | CHECK IN ('activa','mantenimiento','inactiva'); DEFAULT 'activa' | Solo las canchas activas se pueden reservar (RN-08) |
| `created_by` | BIGINT | - | Sí | FK → users.id (SET NULL) | Administrador que creó la cancha (RN-18) |
| `updated_by` | BIGINT | - | Sí | FK → users.id (SET NULL) | Administrador que la modificó por última vez (RN-18) |
| `created_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de creación del registro |
| `updated_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de la última actualización |

## `horarios_cancha`

Horario de atención de cada cancha por día de la semana. Sin fila para un día = cancha cerrada ese día (RN-05).

| Campo | Tipo | Longitud | Nulable | Restricciones | Descripción |
|---|---|---|---|---|---|
| `id` 🔑 | BIGINT | - | No | PK, IDENTITY | Identificador único (identidad autogenerada) |
| `cancha_id` | BIGINT | - | No | FK → canchas.id (CASCADE); UNIQUE(cancha_id, dia_semana) | Cancha a la que pertenece el horario |
| `dia_semana` | SMALLINT | - | No | CHECK entre 1 y 7 | Día ISO: 1 = lunes … 7 = domingo |
| `hora_apertura` | TIME(0) | - | No | CHECK hora exacta | Hora de apertura |
| `hora_cierre` | TIME(0) | - | No | CHECK > hora_apertura; hora exacta | Hora de cierre (la última reserva debe terminar a esta hora) |
| `created_by` | BIGINT | - | Sí | FK → users.id (SET NULL) | Administrador que definió el horario (RN-18) |
| `updated_by` | BIGINT | - | Sí | FK → users.id (SET NULL) | Administrador que lo modificó por última vez (RN-18) |
| `created_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de creación del registro |
| `updated_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de la última actualización |

## `reservas`

Reservas de canchas hechas por los clientes. Guarda el monto vigente al reservar.

| Campo | Tipo | Longitud | Nulable | Restricciones | Descripción |
|---|---|---|---|---|---|
| `id` 🔑 | BIGINT | - | No | PK, IDENTITY | Identificador único (identidad autogenerada) |
| `user_id` | BIGINT | - | No | FK → users.id (RESTRICT) | Cliente que reserva |
| `cancha_id` | BIGINT | - | No | FK → canchas.id (RESTRICT) | Cancha reservada |
| `fecha` | DATE | - | No | - | Fecha de la reserva |
| `hora_inicio` | TIME(0) | - | No | CHECK hora exacta | Hora de inicio (RN-06) |
| `hora_fin` | TIME(0) | - | No | CHECK duración de 1 o 2 horas | Hora de fin (RN-06) |
| `monto` | NUMERIC | 8,2 | No | CHECK > 0 | Monto total = precio_hora × horas, congelado al reservar (RN-12) |
| `estado` | VARCHAR | 12 | No | CHECK IN ('confirmada','cancelada'); DEFAULT 'confirmada' | Estado de la reserva |
| `cancelada_at` | TIMESTAMP(0) | - | Sí | CHECK coherente con estado | Fecha y hora de cancelación |
| `motivo_cancelacion` | VARCHAR | 255 | Sí | CHECK solo si estado = cancelada | Motivo de la cancelación (opcional) |
| `cancelada_por` | BIGINT | - | Sí | FK → users.id (SET NULL) | Usuario que canceló (cliente o administrador) |
| `created_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de creación del registro |
| `updated_at` | TIMESTAMP(0) | - | No | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de la última actualización |

## Relaciones y cardinalidades

| Relación | Clave foránea | Cardinalidad | Significado |
|---|---|---|---|
| `roles` → `users` | `users.rol_id` | 1:N | Un rol tiene cero o muchos usuarios; un usuario tiene exactamente un rol |
| `deportes` → `canchas` | `canchas.deporte_id` | 1:N | Un deporte tiene cero o muchas canchas; una cancha es de un solo deporte |
| `canchas` → `horarios_cancha` | `horarios_cancha.cancha_id` | 1:N | Una cancha tiene de cero a siete horarios (uno por día); cada horario es de una cancha |
| `users` → `reservas` | `reservas.user_id` | 1:N | Un cliente tiene cero o muchas reservas; una reserva es de un solo cliente |
| `canchas` → `reservas` | `reservas.cancha_id` | 1:N | Una cancha tiene cero o muchas reservas; una reserva es de una sola cancha |
| `users` → `reservas` | `reservas.cancelada_por` | 0..1:N | Un usuario puede cancelar cero o muchas reservas; una reserva la cancela como máximo un usuario (opcional) |
| `users` → `canchas` | `canchas.created_by` | 0..1:N | Una cancha la crea como máximo un usuario (auditoría); un usuario puede crear cero o muchas canchas |
| `users` → `canchas` | `canchas.updated_by` | 0..1:N | Una cancha la modifica por última vez como máximo un usuario (auditoría) |
| `users` → `horarios_cancha` | `horarios_cancha.created_by` | 0..1:N | Un horario lo define como máximo un usuario (auditoría) |
| `users` → `horarios_cancha` | `horarios_cancha.updated_by` | 0..1:N | Un horario lo modifica por última vez como máximo un usuario (auditoría) |

## Índices y su justificación

| Índice | Columnas | Justificación |
|---|---|---|
| `users_rol_id_idx` | `users(rol_id)` | Acelera la unión con roles y los filtros por rol |
| `canchas_deporte_id_idx` | `canchas(deporte_id)` | RF-06: consultar canchas por deporte |
| `reservas_cancha_fecha_idx` | `reservas(cancha_id, fecha)` | RF-07 y RF-11: disponibilidad y reservas del día, consultas más frecuentes |
| `reservas_user_estado_idx` | `reservas(user_id, estado, fecha)` | RF-09 y RN-10: listar reservas del cliente y contar sus reservas futuras confirmadas |
| `reservas_inicio_unico` | único parcial `(cancha_id, fecha, hora_inicio)` donde `estado = 'confirmada'` | Defensa adicional de RN-07 |
| `horarios_cancha_dia_unico` | único `(cancha_id, dia_semana)` | Una cancha tiene un solo horario por día |
| `users_email_key` | único `users(email)` | RN-01 |

Las claves foráneas de auditoría (`created_by`, `updated_by`) no tienen índice propio porque no se usan para filtrar.

## Reglas de negocio y dónde se aplican

| Regla | Base de datos | Aplicación (Laravel) |
|---|---|---|
| RN-01 correo único | `UNIQUE users.email` | Validación del formulario |
| RN-02 contraseña ≥ 8 y cifrada | columna `password` (hash bcrypt) | Validación y `Hash` |
| RN-03 bloqueo tras 5 intentos | — | `throttle:5,1` en el login |
| RN-05 horario por cancha y día | trigger `reservas_validar` + tabla `horarios_cancha` | Mensaje al usuario |
| RN-06 hora exacta, 1 o 2 horas | `CHECK reservas_duracion`, `reservas_hora_exacta` | Validación del formulario |
| RN-07 sin solapes | trigger `reservas_validar` con bloqueo por cancha + índice único parcial | Captura el error y avisa |
| RN-08 solo canchas activas | trigger `reservas_validar` | Oculta canchas no activas |
| RN-09 no reservar en el pasado | — (depende de la hora actual) | Validación |
| RN-10 máximo 3 reservas futuras | índice `reservas_user_estado_idx` para contar | Validación en el controlador |
| RN-11 cancelar hasta 2 h antes | `CHECK reservas_cancelacion` y `reservas_motivo` (coherencia) | Validación de plazo |
| RN-12 monto congelado | columna `monto` + `CHECK > 0` | Cálculo al reservar |
| RN-13 canchas no se borran | `ON DELETE RESTRICT` desde reservas | Solo cambia el estado |
| RN-16 usuario inactivo no entra | `CHECK` de `users.estado` | Valida en el login |
| RN-18 auditoría | FK `created_by`, `updated_by`, `cancelada_por` y `CHECK reservas_motivo` | Asigna el usuario autenticado |

No se pueden expresar solo con la base de datos RN-03, RN-09, RN-10 ni el plazo de RN-11, porque dependen de la hora actual o de conteos; se aplican en la aplicación.

## Justificación de normalización (3FN)

- **1FN:** todos los campos son atómicos y no hay grupos repetidos. Los horarios por día no se guardan como columnas (`horario_lunes`, `horario_martes`…), sino como filas en `horarios_cancha`.
- **2FN:** todas las tablas tienen clave primaria simple (`id`), así que no hay dependencias parciales. En `horarios_cancha`, la clave natural `(cancha_id, dia_semana)` determina `hora_apertura` y `hora_cierre` por completo.
- **3FN:** no hay dependencias transitivas. Los datos del deporte viven en `deportes` y no se repiten en `canchas`; los del rol, en `roles`; los de la cancha, en `canchas` y no en `reservas`.
- **Desnormalización justificada (2 campos de `reservas`):**
  - `monto` se guarda porque es un valor histórico: si el precio de la cancha cambia después, las reservas anteriores deben conservar su costo original. No se puede recalcular a partir de `canchas.precio_hora`.
  - `hora_fin` es derivable de `hora_inicio` + duración, pero se guarda para consultar rangos de tiempo y detectar solapes de forma directa, y una restricción (`reservas_duracion`) evita que sea inconsistente.

## Decisiones de diseño

1. **Nombres de columnas de `users`.** Se conservan las columnas estándar de la autenticación de Laravel (`email`, `password`, `remember_token`) para que funcione sin configuración adicional; `name` se renombró a `nombre` por coherencia con el resto del modelo. `password` guarda un **hash bcrypt**, nunca el texto (queda comentado en la base).
2. **`user_id` y `cancelada_por` no son redundantes.** `user_id` es quien reservó; `cancelada_por` es quien canceló y puede ser el cliente o un administrador (HU-15). Sin ese campo no se podría distinguir. Es opcional (`NULL`) porque la mayoría de las reservas no se cancelan, y un `CHECK` impide que tenga valor en una reserva confirmada.
3. **Estados con `VARCHAR` y `CHECK`.** `estado` usa `VARCHAR` con `CHECK (estado IN (...))`, de modo que valores como `'Activa'` en lugar de `'activa'` se rechazan. Se prefirió a un tipo `ENUM` nativo porque agregar o quitar valores obliga a alterar el tipo, y a una tabla de catálogo de estados porque agrega uniones para 2 o 3 valores estables. Es además lo que genera Laravel en PostgreSQL con `$table->enum()`.
4. **Auditoría (RN-18).** Las tablas que edita el administrador (`canchas`, `horarios_cancha`) registran `created_by` y `updated_by`; las reservas registran quién reservó (`user_id`) y quién canceló (`cancelada_por`), y el motivo (`motivo_cancelacion`, opcional). En el diagrama, cada línea punteada de auditoría representa estas dos claves foráneas. No se audita `deportes` ni `roles` porque son catálogos que no cambian desde la aplicación. Como `created_by`, `updated_by` y `cancelada_por` no siguen la convención `{tabla}_id`, el modelo Eloquent debe declarar la clave explícitamente, por ejemplo `belongsTo(User::class, 'created_by')`.
5. **Evitar solapes de reservas.** Se implementa con el trigger `reservas_validar`, que bloquea la cancha mientras valida (así dos solicitudes simultáneas no pasan juntas), más un índice único parcial. La alternativa idiomática de PostgreSQL es una restricción `EXCLUDE`, que requiere la extensión `btree_gist`:
   ```sql
   CREATE EXTENSION IF NOT EXISTS btree_gist;
   ALTER TABLE reservas ADD CONSTRAINT reservas_sin_solape EXCLUDE USING gist (
       cancha_id WITH =, tsrange(fecha + hora_inicio, fecha + hora_fin) WITH &&
   ) WHERE (estado = 'confirmada');
   ```
   No se usa porque no se pudo probar en el entorno de verificación (no incluía `btree_gist`); el trigger sí se probó, incluso con reservas simultáneas.
6. **`dia_semana`** usa la numeración ISO 8601: 1 = lunes … 7 = domingo (documentado en la columna y en la base).
7. **Limitaciones conocidas (fuera de alcance de esta versión).**
   - *Una sola sede:* el PRD define un complejo. Para varias sedes bastaría una tabla `sedes` y `canchas.sede_id`.
   - *Excepciones de horario* (feriados, cierres puntuales, horarios especiales): hoy el horario es semanal y fijo. Se resolvería con una tabla `excepciones_horario(cancha_id, fecha, tipo, hora_apertura, hora_cierre, motivo)` consultada por el trigger.
   - No se incluyen ahora porque ningún requisito del PRD las pide, y el enunciado considera inconsistencia una entidad que no responde a un requisito.
