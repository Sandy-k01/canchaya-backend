# HU-11 — Cancelar Reserva

| Campo | Valor |
|---|---|
| ID | HU-11 |
| Título | Cancelar Reserva |
| Módulo | Reservas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-10 |
| Prioridad (MoSCoW) | Must |
| Estimación | 3 puntos de historia — Validación de plazo y liberación del horario. |
| Dependencias | HU-09, HU-10 |
| Estado | Pendiente |
| Origen | HU-008 (etapa 1, ajustada) |

## Historia

> **Como** cliente,
> **quiero** cancelar una reserva que no usaré,
> **para** liberar el horario y recuperar un cupo de mi límite de reservas.

## Análisis previo

- **Dato:** cubre RF-10 y las reglas RN-10, RN-11, RN-14, RN-18 del PRD.
- **Inferencia:** La cancelación no genera reembolso porque el sistema no maneja pagos.
- **Pendiente de definición:** Política de reembolso.

## Dependencias

- HU-09 Reservar Cancha
- HU-10 Consultar Mis Reservas

## Precondiciones

- El cliente tiene la sesión iniciada.
- La reserva es suya y está confirmada.

## Reglas de negocio

### RN-10 — Límite por cliente
Un cliente puede tener como máximo 3 reservas confirmadas futuras.

### RN-11 — Plazo de cancelación
El cliente cancela hasta 2 horas antes del inicio (inclusive); el administrador, hasta el inicio de la reserva.

### RN-14 — Reservas propias
Un cliente solo ve y cancela sus propias reservas.

### RN-18 — Auditoría y motivo obligatorio
Toda cancelación registra quién canceló y el motivo. El motivo es obligatorio para clientes y administradores.

## Descripción funcional

El cliente elige "Cancelar" en una reserva confirmada e indica el motivo. El sistema valida que sea suya, que el motivo esté presente y que falten 2 horas o más para el inicio; entonces cambia su estado a cancelada, registra quién canceló y el motivo, y libera el horario.

## Criterios de aceptación

### CA-01 — Con anticipación suficiente

**Dado que** faltan más de 2 horas para el inicio

**Cuando** cancela

**Entonces** la reserva queda cancelada y el horario libre

### CA-02 — Límite del plazo

**Dado que** faltan exactamente 2 horas

**Cuando** cancela

**Entonces** la cancelación se acepta

### CA-03 — Fuera de plazo

**Dado que** faltan menos de 2 horas

**Cuando** intenta cancelar

**Entonces** se rechaza con "No se puede cancelar con menos de 2 horas de anticipación"

### CA-04 — Reserva ajena

**Dado que** la reserva es de otro cliente

**Cuando** intenta cancelarla

**Entonces** se le niega el acceso y la reserva sigue confirmada

### CA-05 — Ya cancelada

**Dado que** la reserva ya está cancelada

**Cuando** intenta cancelarla otra vez

**Entonces** ve "La reserva ya está cancelada"

### CA-06 — Libera cupo

**Dado que** el cliente tenía 3 reservas futuras

**Cuando** cancela una y reserva otra

**Entonces** la nueva reserva se acepta

### CA-07 — Motivo obligatorio

**Dado que** el cliente intenta cancelar una reserva

**Cuando** no indica el motivo

**Entonces** se rechaza la cancelación

**Y** la reserva sigue confirmada

## Caso exitoso

Entrada (faltan más de 2 horas para el inicio; indica un motivo y cancela) → Validación de las reglas RN-10, RN-11, RN-14, RN-18 → Procesamiento → Resultado: la reserva queda cancelada con su motivo, se registra quién la canceló y el horario queda libre.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Plazo vencido | Rechazar | Mensaje de plazo | Estado de la reserva |
| Reserva ajena | Denegar | 403/404 | Reserva |
| Ya cancelada | Informar | Mensaje | Reserva |
| Motivo vacío | Rechazar | Motivo obligatorio | Reserva |

## Integridad / no modificación

Si la cancelación falla, la reserva sigue confirmada y el horario ocupado.

## Criterios INVEST

- **Independiente:** solo requiere HU-09, HU-10.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** liberar el horario y recuperar un cupo de mi límite de reservas.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 5 escenarios BDD (1 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — Cancelar una reserva según la anticipación
- `features/reservas.feature` — Un cliente no puede cancelar la reserva de otro
- `features/reservas.feature` — No se puede cancelar una reserva ya cancelada
- `features/reservas.feature` — Cancelar una reserva libera un cupo del límite de 3

