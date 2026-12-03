# HU-14 — Ver Detalle de una Cancha

| Campo | Valor |
|---|---|
| ID | HU-14 |
| Título | Ver Detalle de una Cancha |
| Módulo | Consulta de canchas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-06 |
| Prioridad (MoSCoW) | Should |
| Estimación | 2 puntos de historia — Muestra datos de la cancha y sus horarios por día. |
| Dependencias | HU-04, HU-06 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** cliente,
> **quiero** ver el detalle de una cancha con su deporte, superficie, precio y horarios por día,
> **para** saber cuándo atiende antes de elegir una fecha.

## Análisis previo

- **Dato:** cubre RF-06 y las reglas RN-05 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-04 Registrar Cancha
- HU-06 Definir Horarios de una Cancha

## Precondiciones

- El cliente tiene la sesión iniciada.

## Reglas de negocio

### RN-05 — Horario por cancha y día
Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada.

## Descripción funcional

El cliente abre una cancha y ve deporte, superficie, capacidad, precio por hora y el horario de cada día de la semana, indicando "Cerrado" los días sin horario.

## Criterios de aceptación

### CA-01 — Detalle completo

**Dado que** la cancha tiene horarios definidos

**Cuando** el cliente abre su detalle

**Entonces** ve deporte, superficie, precio y horarios por día

### CA-02 — Día cerrado

**Dado que** la cancha no atiende un día

**Cuando** abre su detalle

**Entonces** ve "Cerrado" ese día

## Caso exitoso

Entrada (la cancha tiene horarios definidos; el cliente abre su detalle) → Validación de las reglas RN-05 → Procesamiento → Resultado: ve deporte, superficie, precio y horarios por día.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Cancha inexistente | Informar | Mensaje 404 | Canchas |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-04, HU-06.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** saber cuándo atiende antes de elegir una fecha.
- **Estimable:** 2 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 2 escenarios BDD (1 con esquema y ejemplos).

## Escenarios BDD

- `features/canchas.feature` — Ver el detalle de una cancha con sus horarios
- `features/canchas.feature` — Horario de cada cancha según el día

