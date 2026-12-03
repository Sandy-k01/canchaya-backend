# HU-07 — Consultar Canchas por Deporte

| Campo | Valor |
|---|---|
| ID | HU-07 |
| Título | Consultar Canchas por Deporte |
| Módulo | Consulta de canchas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-06 |
| Prioridad (MoSCoW) | Must |
| Estimación | 2 puntos de historia — Listado filtrado por deporte. |
| Dependencias | HU-02, HU-04 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** cliente,
> **quiero** ver las canchas de cada deporte con su superficie y precio por hora,
> **para** elegir en qué cancha quiero jugar.

## Análisis previo

- **Dato:** cubre RF-06 y las reglas RN-04, RN-08 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-02 Iniciar Sesión
- HU-04 Registrar Cancha

## Precondiciones

- El cliente tiene la sesión iniciada.

## Reglas de negocio

### RN-04 — Datos de la cancha
Cada cancha pertenece a un solo deporte, su nombre es único y su precio por hora es mayor que 0.

### RN-08 — Cancha reservable
Solo las canchas en estado "activa" se pueden reservar.

## Descripción funcional

El cliente elige un deporte y el sistema lista las canchas activas de ese deporte con su superficie y precio por hora. Si no hay canchas disponibles, muestra un mensaje.

## Criterios de aceptación

### CA-01 — Canchas de un deporte

**Dado que** el deporte tiene canchas activas

**Cuando** el cliente lo consulta

**Entonces** ve cada cancha con su superficie y precio por hora

### CA-02 — Dos canchas por deporte

**Dado que** el complejo tiene Fútbol, Básquet y Tenis

**Cuando** consulta cada deporte

**Entonces** ve 2 canchas en cada uno

### CA-03 — Cancha en mantenimiento

**Dado que** una cancha está en mantenimiento

**Cuando** consulta su deporte

**Entonces** esa cancha no aparece

### CA-04 — Sin canchas

**Dado que** no hay canchas activas del deporte

**Cuando** lo consulta

**Entonces** ve "No hay canchas disponibles para este deporte"

## Caso exitoso

Entrada (el deporte tiene canchas activas; el cliente lo consulta) → Validación de las reglas RN-04, RN-08 → Procesamiento → Resultado: ve cada cancha con su superficie y precio por hora.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Deporte sin canchas activas | Informar | Mensaje vacío | Canchas |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-02, HU-04.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** elegir en qué cancha quiero jugar.
- **Estimable:** 2 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 4 escenarios BDD (1 con esquema y ejemplos).

## Escenarios BDD

- `features/canchas.feature` — Ver las canchas de un deporte
- `features/canchas.feature` — Cada deporte del complejo tiene dos canchas
- `features/canchas.feature` — Las canchas en mantenimiento no se ofrecen al cliente
- `features/canchas.feature` — Deporte sin canchas disponibles

