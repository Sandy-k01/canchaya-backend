# PRD — CanchaYa: sistema de reserva de canchas deportivas (versión 2, segunda etapa)

> **Continuación de la etapa 1.** Este PRD evoluciona el de la primera etapa (`docs/etapa-1/01_PRD_CanchaYa.md`) sobre el mismo sistema y los mismos repositorios. La sección 12 resume qué se conservó y qué cambió, principalmente la especificación de las 6 canchas, sus deportes y horarios.

> Convenciones: **[Supuesto]** = decisión de diseño por no existir un cliente real; **[Pendiente]** = por definir. Los datos de canchas, deportes, horarios y precios de la sección 5 son supuestos del proyecto y se reutilizan en la base de datos (`database/seed.sql`) y en los escenarios BDD.

## 1. Nombre del sistema y problema que resuelve

**Sistema:** CanchaYa — plataforma web para consultar disponibilidad y reservar las canchas de un complejo deportivo, y para que el administrador gestione canchas, horarios y reservas.

**Problema.** [Supuesto] El complejo gestiona sus reservas por llamadas, mensajes o un cuaderno. No hay una vista única de las canchas disponibles ni de sus horarios, por lo que:
- pueden producirse reservas duplicadas (dos clientes para el mismo horario),
- el cliente debe consultar por teléfono qué canchas hay, de qué deporte son y en qué horarios atienden,
- no queda historial ni datos para decidir (ocupación, horarios, precios).

**Solución.** Un sistema web donde el cliente ve qué canchas existen por deporte, sus horarios y su disponibilidad, y reserva en línea; el sistema valida automáticamente el horario de cada cancha y evita choques.

## 2. Objetivos del producto y métricas de éxito

| ID | Objetivo | Métrica de éxito (meta propuesta) | Cómo se verifica |
|---|---|---|---|
| O-01 | Eliminar las reservas duplicadas | M-01: 0 reservas confirmadas solapadas | Consulta SQL de control y escenarios BDD de solape y concurrencia |
| O-02 | Que reservar sea rápido | M-02: una reserva completa en 2 minutos o menos para un cliente registrado | Prueba de usabilidad con 5 usuarios |
| O-03 | Información clara de la oferta | M-03: el 100 % de las canchas (6 de 6) tiene deporte, superficie, precio y horario definidos en el sistema | Revisión de `canchas` y `horarios_cancha` |
| O-04 | Decidir con datos | M-04: ocupación por cancha y por deporte disponible en 5 segundos o menos | Prueba del reporte (RF-12) |
| O-05 | Que el sistema sea el canal principal | M-05: al menos 80 % de las reservas se registran por el sistema a los 3 meses | Conteo mensual de reservas |

## 3. Usuarios / actores y sus necesidades

| Actor | Descripción | Necesidades |
|---|---|---|
| Visitante | Persona sin cuenta | Registrarse para poder reservar |
| Cliente | Persona registrada que juega | Ver canchas por deporte y sus horarios; ver disponibilidad; reservar y cancelar; ver sus reservas |
| Administrador | Encargado del complejo | Registrar y mantener canchas; definir horarios por cancha; supervisar reservas; conocer la ocupación |
| Sistemas externos | Pasarela de pagos, notificaciones | No participan en esta versión |

## 4. Alcance

**Incluye:** registro e inicio de sesión; catálogo de deportes y canchas; horarios de atención por cancha y día; consulta de disponibilidad; reserva y cancelación; historial del cliente; reservas del día y reporte de ocupación para el administrador.

**No incluye (Won't):** pagos en línea (el pago es presencial), facturación, notificaciones por correo o mensaje, recuperación de contraseña, aplicación móvil nativa, torneos y ligas, varias sedes y excepciones de horario (feriados y cierres puntuales).

## 5. Oferta del complejo: deportes, canchas y horarios

El complejo tiene **6 canchas** para **3 deportes** (2 de fútbol, 2 de básquet y 2 de tenis). Estos datos atienden la observación del docente de especificar cuántas canchas hay, para qué deportes y en qué horarios.

### 5.1 Deportes

| Deporte | Cantidad de canchas | Canchas |
|---|---|---|
| Fútbol | 2 | Fútbol 1, Fútbol 2 |
| Básquet | 2 | Básquet 1, Básquet 2 |
| Tenis | 2 | Tenis 1, Tenis 2 |

### 5.2 Canchas

| Cancha | Deporte | Superficie | Capacidad (jugadores) | Precio por hora (Bs) |
|---|---|---|---|---|
| Fútbol 1 | Fútbol | Césped sintético | 14 | 120 |
| Fútbol 2 | Fútbol | Césped sintético | 14 | 120 |
| Básquet 1 | Básquet | Cemento pulido | 10 | 90 |
| Básquet 2 | Básquet | Cemento pulido | 10 | 90 |
| Tenis 1 | Tenis | Arcilla | 4 | 70 |
| Tenis 2 | Tenis | Arcilla | 4 | 70 |

### 5.3 Horarios de atención por cancha

Cada cancha tiene su horario por día de la semana. La última reserva debe terminar a la hora de cierre. **Básquet 2 cierra los lunes** (limpieza semanal) y las canchas de tenis atienden solo con luz natural.

| Cancha | Lun | Mar | Mié | Jue | Vie | Sáb | Dom | Horas por semana |
|---|---|---|---|---|---|---|---|---|
| Fútbol 1 | 14:00–23:00 | 14:00–23:00 | 14:00–23:00 | 14:00–23:00 | 14:00–23:00 | 08:00–23:00 | 08:00–23:00 | 75 |
| Fútbol 2 | 14:00–23:00 | 14:00–23:00 | 14:00–23:00 | 14:00–23:00 | 14:00–23:00 | 08:00–23:00 | 08:00–23:00 | 75 |
| Básquet 1 | 15:00–22:00 | 15:00–22:00 | 15:00–22:00 | 15:00–22:00 | 15:00–22:00 | 09:00–21:00 | 09:00–21:00 | 59 |
| Básquet 2 | Cerrado | 15:00–22:00 | 15:00–22:00 | 15:00–22:00 | 15:00–22:00 | 09:00–21:00 | 09:00–21:00 | 52 |
| Tenis 1 | 07:00–19:00 | 07:00–19:00 | 07:00–19:00 | 07:00–19:00 | 07:00–19:00 | 07:00–19:00 | 07:00–19:00 | 84 |
| Tenis 2 | 07:00–19:00 | 07:00–19:00 | 07:00–19:00 | 07:00–19:00 | 07:00–19:00 | 07:00–19:00 | 07:00–19:00 | 84 |
| **Total del complejo** | | | | | | | | **429** |

## 6. Reglas de negocio

| ID | Regla | Descripción |
|---|---|---|
| RN-01 | Correo único | El correo electrónico de cada usuario es único. |
| RN-02 | Contraseña segura | La contraseña tiene mínimo 8 caracteres y se almacena cifrada (bcrypt). |
| RN-03 | Bloqueo por intentos | Tras 5 intentos fallidos de inicio de sesión en un minuto, se bloquea temporalmente el acceso. |
| RN-04 | Datos de la cancha | Cada cancha pertenece a un solo deporte, su nombre es único y su precio por hora es mayor que 0. |
| RN-05 | Horario por cancha y día | Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada. |
| RN-06 | Reserva por horas | La reserva empieza en una hora exacta y dura 1 o 2 horas. |
| RN-07 | Sin solapes | No pueden existir dos reservas confirmadas que se solapen en la misma cancha y fecha. Las canceladas liberan el horario. |
| RN-08 | Cancha reservable | Solo las canchas en estado "activa" se pueden reservar. |
| RN-09 | Sin reservas en el pasado | No se puede reservar en una fecha y hora que ya pasaron. |
| RN-10 | Límite por cliente | Un cliente puede tener como máximo 3 reservas confirmadas futuras. |
| RN-11 | Plazo de cancelación | El cliente cancela hasta 2 horas antes del inicio (inclusive); el administrador, hasta el inicio de la reserva. |
| RN-12 | Monto congelado | Monto = precio por hora x horas reservadas, y se guarda en la reserva; un cambio posterior de precio no lo altera. |
| RN-13 | Canchas no se eliminan | Una cancha con reservas futuras confirmadas no puede pasar a mantenimiento o inactiva; las canchas no se borran, se inactivan. |
| RN-14 | Reservas propias | Un cliente solo ve y cancela sus propias reservas. |
| RN-15 | Consistencia de horarios | No se puede cambiar el horario de un día si deja reservas confirmadas futuras fuera del nuevo horario. |
| RN-16 | Usuario inactivo | Un usuario inactivo no puede iniciar sesión. |
| RN-17 | Funciones del administrador | Solo el administrador gestiona canchas y horarios y ve las reservas de todos los clientes. |
| RN-18 | Auditoría | Se registra qué administrador crea o modifica canchas y horarios (`created_by`, `updated_by`) y quién cancela una reserva, con su motivo obligatorio (`cancelada_por`, `motivo_cancelacion`). |

## 7. Requisitos funcionales

| ID | Requisito | Descripción | Actor | MoSCoW | Reglas |
|---|---|---|---|---|---|
| RF-01 | Registrar cliente | Una persona se registra con nombre, correo, teléfono y contraseña. Se crea un usuario con rol cliente. | Visitante | Must | RN-01, RN-02 |
| RF-02 | Iniciar y cerrar sesión | Los usuarios acceden con correo y contraseña y cierran su sesión. El acceso se limita por rol. | Administrador, Cliente | Must | RN-03, RN-16 |
| RF-03 | Registrar cancha | El administrador registra una cancha con su deporte, superficie, capacidad y precio por hora. | Administrador | Must | RN-04, RN-17, RN-18 |
| RF-04 | Actualizar cancha y su estado | El administrador edita los datos de una cancha y la pasa a activa, mantenimiento o inactiva. | Administrador | Must | RN-04, RN-12, RN-13, RN-18 |
| RF-05 | Definir horarios por cancha | El administrador define para cada cancha su horario de atención por día de la semana. | Administrador | Must | RN-05, RN-15, RN-17, RN-18 |
| RF-06 | Consultar canchas por deporte y su detalle | El cliente ve las canchas de cada deporte con superficie, precio y horarios por día. | Cliente | Must | RN-04, RN-05, RN-08 |
| RF-07 | Consultar disponibilidad | El cliente ve los bloques libres y ocupados de una cancha en una fecha. | Cliente | Must | RN-05, RN-07, RN-08, RN-09 |
| RF-08 | Reservar cancha | El cliente reserva una cancha en una fecha y hora libres, por 1 o 2 horas; el sistema calcula el monto. | Cliente | Must | RN-05, RN-06, RN-07, RN-08, RN-09, RN-10, RN-12 |
| RF-09 | Consultar mis reservas | El cliente ve sus reservas con estado y monto. | Cliente | Should | RN-14 |
| RF-10 | Cancelar reserva | El cliente cancela una reserva dentro del plazo; el administrador puede cancelar cualquiera que no haya comenzado. | Cliente, Administrador | Must | RN-10, RN-11, RN-14, RN-17, RN-18 |
| RF-11 | Consultar reservas del día | El administrador ve las reservas de una fecha, filtrables por cancha. | Administrador | Should | RN-17 |
| RF-12 | Reporte de ocupación | El administrador ve el porcentaje de ocupación por cancha y por deporte en un rango de fechas. | Administrador | Could | RN-05, RN-07 |

## 8. Requisitos no funcionales

| ID | Categoría | Requisito |
|---|---|---|
| RNF-01 | Seguridad | Las contraseñas se almacenan cifradas con bcrypt y nunca en texto plano |
| RNF-02 | Seguridad | El acceso a las funciones depende del rol; las rutas protegidas exigen sesión (tokens) |
| RNF-03 | Seguridad | El inicio de sesión se limita a 5 intentos por minuto para frenar ataques de fuerza bruta |
| RNF-04 | Seguridad | Todos los datos de entrada se validan en el servidor y las consultas usan parámetros (sin inyección SQL) |
| RNF-05 | Rendimiento | La consulta de disponibilidad responde en 2 segundos o menos con hasta 10 000 reservas registradas [Supuesto] |
| RNF-06 | Rendimiento | Registrar una reserva toma 3 segundos o menos en condiciones normales |
| RNF-07 | Disponibilidad | El sistema está disponible durante el horario de atención del complejo (07:00 a 23:00) con 99 % mensual o más; copia de seguridad diaria de la base de datos [Supuesto] |
| RNF-08 | Usabilidad | Interfaz en español, adaptable a celular, con mensajes de error claros que indican cómo corregir |
| RNF-09 | Integridad | Nunca existen dos reservas confirmadas solapadas, ni siquiera con solicitudes simultáneas (bloqueo por cancha en la base de datos) |
| RNF-10 | Mantenibilidad | Arquitectura MVC, esquema versionado y código en Git |
| RNF-11 | Compatibilidad | Funciona en las versiones actuales de Chrome, Firefox, Edge y Safari |

## 9. Supuestos, restricciones y riesgos

**Supuestos**
- [Supuesto] Un solo complejo, con las 6 canchas descritas.
- [Supuesto] Los horarios, precios y superficies de la sección 5.
- [Supuesto] El pago se hace en el local; la reserva queda confirmada de inmediato.
- [Supuesto] Las metas de la sección 2 son propuestas y deben validarse con un complejo real.

**Restricciones**
- PostgreSQL como motor de base de datos, Laravel 12 para el backend y Quasar para el frontend (definido por la materia).
- Un solo tramo horario por cancha y día; sin horarios por feriados.
- Reservas de 1 o 2 horas, en horas exactas.

**Riesgos**

| ID | Riesgo | Probabilidad | Impacto | Mitigación |
|---|---|---|---|---|
| R-01 | Reservas simultáneas del mismo horario | Media | Alto | Bloqueo por cancha en un trigger de la base de datos + índice único parcial (probado) |
| R-02 | Reglas y horarios no validados con un complejo real | Media | Medio | Validar la sección 5 con un administrador real antes de implementar |
| R-03 | Pérdida de datos | Baja | Alto | Copias de seguridad diarias (RNF-07) |
| R-04 | Acceso no autorizado | Baja | Alto | Roles, tokens y límite de intentos (RNF-01 a RNF-04) |
| R-05 | Cambio de horarios con reservas ya hechas | Media | Medio | Regla RN-15 |
| R-06 | El modelo soporta una sola sede y horarios semanales fijos (sin feriados) | Media | Medio | Extender con las tablas `sedes` y `excepciones_horario` (ver diccionario de datos) |

## 10. Tecnologías

PostgreSQL (scripts probados en 16.2; destino 18), Laravel 12 (PHP 8.2), Quasar (Vue 3), Cucumber.js para BDD y Git para el repositorio.

## 11. Artefactos relacionados

- Historias de usuario: `docs/historias-usuario.md`
- Modelo entidad-relación y diccionario de datos: `docs/modelo-er/`
- Base de datos: `database/schema.sql` y `database/seed.sql`
- Escenarios BDD: `features/*.feature`
- Trazabilidad: `docs/trazabilidad.md`

## 12. Evolución respecto a la etapa 1

### 12.1 Qué se conserva
El sistema CanchaYa, su tecnología (Laravel, PostgreSQL y Quasar), el login con Sanctum, los roles administrador y cliente, y las reglas de reserva (horas exactas, 1 o 2 horas, sin solapes, máximo 3 reservas futuras, cancelación hasta 2 horas antes).

### 12.2 Qué cambia
| Tema | Etapa 1 | Etapa 2 |
|---|---|---|
| Canchas | 2 canchas genéricas ("Cancha 1" y "Cancha 2") sin detalle | 6 canchas: 2 de fútbol, 2 de básquet y 2 de tenis, con superficie, capacidad y precio |
| Deportes | Texto libre | Catálogo de deportes |
| Horarios | Un horario global de 08:00 a 22:00 | Horario por cancha y por día de la semana (Básquet 2 cierra los lunes) |
| Reglas | 14 | 18 (nuevas: horario por cancha, consistencia de horarios, usuario inactivo, funciones del administrador y auditoría) |
| Estados de cancha | activa, inactiva | activa, mantenimiento, inactiva |
| Funciones nuevas | — | Consultar canchas por deporte, detalle de cancha, cerrar sesión, cancelar como administrador, reporte de ocupación |

### 12.3 Equivalencia de requisitos
| Etapa 1 | Etapa 2 |
|---|---|
| FR-001 Registro de cliente | RF-01 |
| FR-002 Inicio y cierre de sesión | RF-02 |
| FR-003 Registrar cancha | RF-03 |
| FR-004 Actualizar cancha y estado | RF-04 |
| — | RF-05 Definir horarios por cancha (nuevo) |
| — | RF-06 Consultar canchas por deporte y detalle (nuevo) |
| FR-005 Consultar disponibilidad | RF-07 |
| FR-006 Reservar cancha | RF-08 |
| FR-007 Consultar mis reservas | RF-09 |
| FR-008 Cancelar reserva | RF-10 |
| FR-009 Reservas del día | RF-11 |
| — | RF-12 Reporte de ocupación (nuevo) |

### 12.4 Equivalencia de reglas de negocio
BR-001 → RN-01; BR-002 → RN-02; BR-011 → RN-03; BR-003 → RN-05 (ahora por cancha); BR-004 → RN-06; BR-005 → RN-07; BR-006 → RN-08; BR-007 → RN-09; BR-008 → RN-10; BR-009 → RN-11; BR-010 → RN-12; BR-012 y BR-013 → RN-13; BR-014 → RN-14. Nuevas: RN-04 (datos de la cancha), RN-15, RN-16, RN-17 y RN-18.

### 12.5 Alineación pendiente entre la aplicación y el diseño
La aplicación Laravel de la etapa 1 todavía usa un modelo más simple que `database/schema.sql`:

| Aspecto | Aplicación (etapa 1) | Diseño (etapa 2) |
|---|---|---|
| Nombre del usuario | `users.name` | `users.nombre` |
| Rol | `users.rol` (texto) | `roles` y `users.rol_id` |
| Deporte | `canchas.deporte` (texto) | tabla `deportes` y `canchas.deporte_id` |
| Horarios | no existen | tabla `horarios_cancha` |
| Auditoría | no existe | `created_by`, `updated_by` y `motivo_cancelacion` |

El `seed` de la aplicación ya puede cargar las 6 canchas con su deporte (ver README); migrar la estructura al diseño completo es el siguiente paso.
