# HU-08 — Consultar Disponibilidad

| Campo | Valor |
|---|---|
| ID | HU-08 |
| Título | Consultar Disponibilidad |
| Módulo | Reservas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-07 |
| Prioridad (MoSCoW) | Must |
| Estimación | 5 puntos de historia — Cruza horario de la cancha con reservas confirmadas para armar bloques. |
| Dependencias | HU-02, HU-06, HU-07 |
| Estado | Pendiente |
| Origen | HU-005 (etapa 1, ajustada) |

## Historia

> **Como** cliente,
> **quiero** ver qué horarios están libres u ocupados en una cancha para una fecha,
> **para** elegir cuándo jugar sin consultar por teléfono.

## Análisis previo

- **Dato:** cubre RF-07 y las reglas RN-05, RN-07, RN-08, RN-09 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-02 Iniciar Sesión
- HU-06 Definir Horarios de una Cancha
- HU-07 Consultar Canchas por Deporte

## Precondiciones

- El cliente tiene la sesión iniciada.
- La cancha existe.

## Reglas de negocio

### RN-05 — Horario por cancha y día
Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada.

### RN-07 — Sin solapes
No pueden existir dos reservas confirmadas que se solapen en la misma cancha y fecha. Las canceladas liberan el horario.

### RN-08 — Cancha reservable
Solo las canchas en estado "activa" se pueden reservar.

### RN-09 — Sin reservas en el pasado
No se puede reservar en una fecha y hora que ya pasaron.

## Descripción funcional

El cliente elige cancha y fecha. El sistema muestra bloques de una hora dentro del horario de la cancha ese día, marcando los ocupados por reservas confirmadas. Si la cancha está cerrada, en mantenimiento o la fecha ya pasó, informa el motivo.

## Criterios de aceptación

### CA-01 — Bloques libres y ocupados

**Dado que** la cancha tiene reservas confirmadas ese día

**Cuando** se consulta la fecha

**Entonces** se ven los bloques del horario, con los reservados como ocupados

### CA-02 — Reserva cancelada

**Dado que** una reserva fue cancelada

**Cuando** se consulta la fecha

**Entonces** su bloque aparece libre

### CA-03 — Cancha cerrada

**Dado que** la cancha no atiende ese día

**Cuando** se consulta la fecha

**Entonces** se muestra "La cancha está cerrada ese día" sin bloques

### CA-04 — Fecha pasada

**Dado que** la fecha es anterior a hoy

**Cuando** se consulta

**Entonces** se muestra "No se puede reservar en una fecha pasada"

### CA-05 — Cancha en mantenimiento

**Dado que** la cancha está en mantenimiento

**Cuando** se consulta

**Entonces** se muestra "La cancha no está disponible"

## Caso exitoso

Entrada (la cancha tiene reservas confirmadas ese día; se consulta la fecha) → Validación de las reglas RN-05, RN-07, RN-08, RN-09 → Procesamiento → Resultado: se ven los bloques del horario, con los reservados como ocupados.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Fecha pasada | Rechazar la consulta | Mensaje | Reservas |
| Cancha no disponible | Informar | Mensaje | Reservas |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-02, HU-06, HU-07.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** elegir cuándo jugar sin consultar por teléfono.
- **Estimable:** 5 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 5 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — Ver los bloques libres y ocupados de una cancha
- `features/reservas.feature` — Una reserva cancelada libera su horario
- `features/reservas.feature` — Una cancha cerrada ese día no muestra bloques
- `features/reservas.feature` — Rechazar la consulta de una fecha pasada
- `features/reservas.feature` — Una cancha en mantenimiento no ofrece disponibilidad

