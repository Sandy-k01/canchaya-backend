# CanchaYa - Plataforma de Reserva de Canchas Deportivas
## Documento de Requisitos del Producto (PRD)

> Taller de Sistemas III - UBI Sub Sede La Paz.
> Convención: **[Dato]** = proporcionado, **[Supuesto]** = decisión del equipo por no existir levantamiento real, **[Pendiente]** = por definir.

---

## 0. Levantamiento inicial de información

### 0.1 Datos generales
| Campo | Descripción |
|---|---|
| Nombre del proyecto | CanchaYa |
| Tipo de producto | Web (aplicación con Laravel + panel con Quasar) |
| Área | Deportes / servicios de alquiler |
| Descripción breve | Sistema para consultar disponibilidad y reservar canchas deportivas, y para que el administrador controle canchas y reservas. |
| Estado del proyecto | Propuesta (sistema nuevo) |

### 0.2 Identificación del problema [Supuesto]
- **Problema principal:** la reserva de canchas se gestiona por llamadas, mensajes o cuaderno, sin una vista única de disponibilidad.
- **Cómo se hace hoy:** el cliente consulta por teléfono/mensaje; el encargado revisa un registro manual y confirma.
- **Personas afectadas:** clientes que reservan y administradores del complejo.
- **Consecuencias:** posibles reservas duplicadas (dos clientes para el mismo horario), tiempo perdido en consultas y falta de historial.
- **Necesidad:** centralizar canchas y reservas, y validar automáticamente la disponibilidad.

### 0.3 Usuarios y actores
| Actor | Descripción | ¿Usa el sistema? |
|---|---|---|
| Administrador | Gestiona canchas y supervisa reservas | Sí |
| Cliente | Consulta disponibilidad, reserva y cancela | Sí |
| Sistema externo | Pasarela de pagos / notificaciones | No (fuera de alcance v1) |

*Actor omitido detectado:* no se identifica un "recepcionista"; sus funciones las asume el Administrador en esta versión.

### 0.4 Tecnologías propuestas
Laravel 12 (PHP 8.2+), PostgreSQL, XAMPP (Apache + PHP), pgAdmin, Composer, Node.js >= 22.12, Quasar Admin (Vue 3 + Vite) como plantilla frontend.

---

## 1. Introducción

### 1.1 Propósito
Definir los requisitos de CanchaYa, plataforma web que centraliza la información de canchas deportivas y automatiza el proceso de reserva, evitando conflictos de horario y dando trazabilidad a cada reserva.

### 1.2 Alcance
**Incluye:** registro/autenticación de usuarios, gestión de canchas, consulta de disponibilidad, reserva y cancelación, historial del cliente, consulta de reservas por el administrador.
**No incluye:** pagos en línea, facturación, torneos, notificaciones por correo/SMS, aplicación móvil nativa.

### 1.3 Audiencia
Clientes, administrador, docente/evaluador del taller y desarrolladores.

### 1.4 Referencias
ISO/IEC/IEEE 29148; ISO/IEC 25010; guías del taller (Historias de Usuario, MVC Backend, MVC Frontend).

### 1.5 Definiciones
| Término | Definición |
|---|---|
| Cancha | Espacio deportivo reservable con precio por hora |
| Reserva | Bloqueo de una cancha en fecha y rango horario por un cliente |
| Bloque | Hora completa de uso (ej. 18:00-19:00) |
| FR / NFR / BR | Requisito funcional / no funcional / regla de negocio |

---

## 2. Descripción general

### 2.1 Perspectiva del producto
Sistema web independiente, accesible desde navegador. No se integra con otros sistemas en la v1.

### 2.2 Funciones principales
Gestión de canchas · Consulta de disponibilidad · Reserva y cancelación · Historial de reservas · Supervisión del día por el administrador.

### 2.3 Características de los usuarios
| Rol | Responsabilidades | Conocimiento técnico | Interacción |
|---|---|---|---|
| Administrador | Alta/edición de canchas, supervisión de reservas | Medio | Acceso total al panel |
| Cliente | Reservar y administrar sus propias reservas | Bajo | Solo su información |

### 2.4 Restricciones, supuestos y dependencias
**Restricciones:** Laravel + PostgreSQL (definido por la materia); acceso solo vía navegador.
**Supuestos [Supuesto]:** horario de atención 08:00-22:00 todos los días; pago en el local (fuera del sistema); un único complejo.
**Dependencias:** servidor PHP 8.2+, PostgreSQL 13+, conexión a internet.

### 2.5 Entorno operativo
Windows con XAMPP (Apache/PHP), PostgreSQL + pgAdmin, navegador actual (Chrome, Firefox, Edge, Safari).

---

## 3. Reglas de negocio [Supuesto, definidas por el equipo]

| ID | Regla |
|---|---|
| BR-001 | El correo electrónico de cada usuario es único. |
| BR-002 | La contraseña tiene mínimo 8 caracteres y se almacena con hash (bcrypt). |
| BR-003 | El horario de atención es 08:00-22:00; las reservas empiezan en hora exacta. |
| BR-004 | Una reserva dura 1 o 2 horas y debe terminar a más tardar a las 22:00. |
| BR-005 | No pueden existir dos reservas confirmadas que se solapen en la misma cancha y fecha. |
| BR-006 | Solo las canchas en estado "activa" pueden reservarse. |
| BR-007 | No se puede reservar en fecha/hora que ya pasó. |
| BR-008 | Un cliente puede tener como máximo 3 reservas confirmadas futuras. |
| BR-009 | Una reserva solo puede cancelarse hasta 2 horas antes de su inicio. |
| BR-010 | Monto de la reserva = precio por hora de la cancha x horas reservadas. |
| BR-011 | Tras 5 intentos fallidos de inicio de sesión, se bloquea temporalmente el acceso (1 minuto). |
| BR-012 | Una cancha con reservas futuras confirmadas no puede pasar a "inactiva". |
| BR-013 | Las canchas no se eliminan físicamente; se inactivan (conserva historial). |
| BR-014 | Un cliente solo ve y cancela sus propias reservas. |

---

## 4. Requerimientos funcionales

### 4.1 Autenticación y usuarios
**FR-001 - Registro de cliente.** Entradas: nombre, correo, teléfono, contraseña y confirmación. Valida BR-001, BR-002. Salida: cuenta con rol cliente. Prioridad: Pendiente de priorización. Verificación: prueba con datos válidos y correo repetido. -> HU-001
**FR-002 - Inicio y cierre de sesión.** Entradas: correo y contraseña. Valida BR-011. Redirige según rol. -> HU-002

### 4.2 Gestión de canchas (Administrador)
**FR-003 - Registrar cancha.** Entradas: nombre, deporte, precio por hora, estado. Nombre único. -> HU-003
**FR-004 - Actualizar cancha y su estado.** Valida BR-012, BR-013. -> HU-004

### 4.3 Reservas
**FR-005 - Consultar disponibilidad.** Entradas: fecha (y deporte opcional). Salida: canchas activas con bloques libres/ocupados. -> HU-005
**FR-006 - Reservar cancha.** Entradas: cancha, fecha, hora de inicio, duración. Valida BR-003 a BR-008 y calcula BR-010. -> HU-006
**FR-007 - Consultar mis reservas.** Lista de reservas del cliente con estado y monto (BR-014). -> HU-007
**FR-008 - Cancelar reserva.** Valida BR-009, BR-014. Libera el horario. -> HU-008
**FR-009 - Consultar reservas del día.** El administrador ve las reservas de una fecha, filtrables por cancha. -> HU-009

---

## 5. Requerimientos no funcionales
| Categoría | Requisito |
|---|---|
| Rendimiento | Consultas en menos de 2 s; registro de reserva en menos de 3 s (carga normal). |
| Seguridad | Contraseñas con bcrypt; protección CSRF y validación de entradas (Laravel); acceso por rol; HTTPS en producción. |
| Disponibilidad | Respaldo periódico de la base de datos (frecuencia: Pendiente de definición). |
| Usabilidad | Interfaz en español, mensajes de error claros, navegación consistente. |
| Compatibilidad | Chrome, Firefox, Edge y Safari recientes; diseño responsive. |
| Mantenibilidad | Patrón MVC, migraciones versionadas, nombres consistentes. |
| Integridad | Sin reservas solapadas aun con peticiones simultáneas (transacción + bloqueo). |

## 6. Interfaces externas
- **Usuario:** web responsiva; menú lateral (plantilla Quasar Admin).
- **Software:** ninguna integración en v1.
- **Comunicación:** HTTP/HTTPS.

## 7. Datos
Entidades: **usuarios** (rol), **canchas**, **reservas**. Retención y archivado: Pendiente de definición. Las canchas no se eliminan (BR-013).

## 8. Verificación y validación
Criterios en formato Dado/Cuando/Entonces (ver `historias-usuario/`). Métodos: prueba funcional, inspección y demostración.

## 9. Apéndices

### A. Matriz de trazabilidad
| Problema | Objetivo | Funcionalidad | Requisito | HU | Verificación |
|---|---|---|---|---|---|
| Reservas duplicadas | Evitar conflictos de horario | Reservar cancha | FR-006 | HU-006 | Prueba de solape de horarios |
| Sin vista de disponibilidad | Consultar horarios libres | Disponibilidad | FR-005 | HU-005 | Prueba de consulta por fecha |
| Gestión manual | Centralizar canchas | Gestión de canchas | FR-003/004 | HU-003/004 | Prueba de alta/edición |
| Sin historial | Dar seguimiento al cliente | Mis reservas | FR-007/008 | HU-007/008 | Prueba de listado/cancelación |

### B. Riesgos
| ID | Riesgo | Prob. | Impacto | Mitigación |
|---|---|---|---|---|
| R-001 | Reservas simultáneas al mismo horario | Media | Alta | Transacción con bloqueo de fila + índice único parcial |
| R-002 | Pérdida de datos | Baja | Alta | Respaldos de PostgreSQL |
| R-003 | Acceso no autorizado | Baja | Alta | Roles y middleware de autenticación |
| R-004 | Reglas de negocio no validadas con usuarios reales | Media | Media | Validar supuestos con un complejo deportivo |

### C. Mapa de HU
HU-001 Registrar Cliente · HU-002 Iniciar Sesión · HU-003 Registrar Cancha · HU-004 Actualizar Cancha · HU-005 Consultar Disponibilidad · HU-006 Reservar Cancha · HU-007 Consultar Mis Reservas · HU-008 Cancelar Reserva · HU-009 Consultar Reservas del Día
