# HU-12 — Consultar Reservas del Día

| Campo | Valor |
|---|---|
| ID | HU-12 |
| Título | Consultar Reservas del Día |
| Módulo | Reservas |
| Actor principal | Administrador |
| Requisitos que cubre | RF-11 |
| Prioridad (MoSCoW) | Should |
| Estimación | 3 puntos de historia — Listado con filtros por fecha y cancha. |
| Dependencias | HU-02, HU-09 |
| Estado | Pendiente |
| Origen | HU-009 (etapa 1, ajustada) |

## Historia

> **Como** administrador,
> **quiero** ver las reservas de una fecha y filtrarlas por cancha,
> **para** preparar la atención del día y detectar horarios libres.

## Análisis previo

- **Dato:** cubre RF-11 y las reglas RN-17 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-02 Iniciar Sesión
- HU-09 Reservar Cancha

## Precondiciones

- El administrador tiene la sesión iniciada.

## Reglas de negocio

### RN-17 — Funciones del administrador
Solo el administrador gestiona canchas y horarios y ve las reservas de todos los clientes.

## Descripción funcional

El administrador elige una fecha (por defecto hoy) y, opcionalmente, una cancha. El sistema lista las reservas ordenadas por hora con cliente, cancha, horario, monto y estado.

## Criterios de aceptación

### CA-01 — Listado ordenado

**Dado que** hay reservas ese día

**Cuando** el administrador consulta la fecha

**Entonces** ve las reservas ordenadas por hora con sus datos

### CA-02 — Filtro por cancha

**Dado que** hay reservas en varias canchas

**Cuando** filtra por una cancha

**Entonces** ve solo las de esa cancha

### CA-03 — Sin reservas

**Dado que** no hay reservas ese día

**Cuando** consulta

**Entonces** ve "No hay reservas para esta fecha"

### CA-04 — Acceso restringido

**Dado que** un cliente tiene la sesión iniciada

**Cuando** intenta abrir la pantalla

**Entonces** se le niega el acceso

## Caso exitoso

Entrada (hay reservas ese día; el administrador consulta la fecha) → Validación de las reglas RN-17 → Procesamiento → Resultado: ve las reservas ordenadas por hora con sus datos.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Rol sin permiso | Denegar | Acceso denegado | Reservas |
| Fecha inválida | Rechazar | Mensaje | Reservas |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-02, HU-09.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** preparar la atención del día y detectar horarios libres.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 4 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — El administrador ve las reservas del día ordenadas por hora
- `features/reservas.feature` — Filtrar las reservas del día por cancha
- `features/reservas.feature` — Un día sin reservas muestra un mensaje
- `features/reservas.feature` — Un cliente no puede ver las reservas de todos

