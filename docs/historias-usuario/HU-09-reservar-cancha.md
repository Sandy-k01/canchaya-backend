# HU-09 — Reservar Cancha

| Campo | Valor |
|---|---|
| ID | HU-09 |
| Título | Reservar Cancha |
| Módulo | Reservas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-08 |
| Prioridad (MoSCoW) | Must |
| Estimación | 8 puntos de historia — Muchas reglas de negocio, cálculo de monto y control de concurrencia. |
| Dependencias | HU-02, HU-06, HU-08 |
| Estado | Pendiente |
| Origen | HU-006 (etapa 1, ajustada) |

## Historia

> **Como** cliente,
> **quiero** reservar una cancha en una fecha y hora libres, por 1 o 2 horas,
> **para** asegurar mi horario de juego.

## Análisis previo

- **Dato:** cubre RF-08 y las reglas RN-05, RN-06, RN-07, RN-08, RN-09, RN-10, RN-12 del PRD.
- **Inferencia:** El pago se hace en el local; la reserva queda confirmada de inmediato.
- **Pendiente de definición:** Confirmación por correo o mensaje.

## Dependencias

- HU-02 Iniciar Sesión
- HU-06 Definir Horarios de una Cancha
- HU-08 Consultar Disponibilidad

## Precondiciones

- El cliente tiene la sesión iniciada.
- La cancha está activa y el bloque está libre.

## Reglas de negocio

### RN-05 — Horario por cancha y día
Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada.

### RN-06 — Reserva por horas
La reserva empieza en una hora exacta y dura 1 o 2 horas.

### RN-07 — Sin solapes
No pueden existir dos reservas confirmadas que se solapen en la misma cancha y fecha. Las canceladas liberan el horario.

### RN-08 — Cancha reservable
Solo las canchas en estado "activa" se pueden reservar.

### RN-09 — Sin reservas en el pasado
No se puede reservar en una fecha y hora que ya pasaron.

### RN-10 — Límite por cliente
Un cliente puede tener como máximo 3 reservas confirmadas futuras.

### RN-12 — Monto congelado
Monto = precio por hora x horas reservadas, y se guarda en la reserva; un cambio posterior de precio no lo altera.

## Descripción funcional

El cliente elige cancha, fecha, hora de inicio y duración. El sistema valida horario de la cancha, hora exacta, duración, que no esté en el pasado, que no se solape, que la cancha esté activa y que el cliente tenga menos de 3 reservas futuras. Si todo es válido, registra la reserva confirmada con el monto calculado.

## Criterios de aceptación

### CA-01 — Reserva exitosa

**Dado que** la cancha está libre y el cliente cumple las reglas

**Cuando** reserva 16:00 por 2 horas

**Entonces** se crea una reserva confirmada con monto = precio por hora x 2

### CA-02 — Horario ocupado

**Dado que** existe una reserva confirmada que se solapa

**Cuando** el cliente intenta reservar

**Entonces** se rechaza con "Horario no disponible"

### CA-03 — Reserva contigua

**Dado que** una reserva termina a las 20:00

**Cuando** otro cliente reserva desde las 20:00

**Entonces** la reserva se acepta

### CA-04 — Fuera de horario

**Dado que** el bloque queda fuera del horario de la cancha o la cancha está cerrada ese día

**Cuando** intenta reservar

**Entonces** se rechaza con el mensaje correspondiente

### CA-05 — Duración inválida

**Dado que** la duración no es de 1 ni de 2 horas

**Cuando** intenta reservar

**Entonces** se rechaza con "La duración debe ser de 1 o 2 horas"

### CA-06 — Hora no exacta

**Dado que** la hora de inicio tiene minutos

**Cuando** intenta reservar

**Entonces** se rechaza con "La reserva debe iniciar en una hora exacta"

### CA-07 — Límite de 3

**Dado que** el cliente tiene 3 reservas confirmadas futuras

**Cuando** intenta una cuarta

**Entonces** se rechaza con "Alcanzaste el máximo de 3 reservas futuras"

### CA-08 — Cancha en mantenimiento

**Dado que** la cancha no está activa

**Cuando** intenta reservar

**Entonces** se rechaza con "La cancha no está disponible"

### CA-09 — Reserva en el pasado

**Dado que** la hora de inicio ya pasó

**Cuando** intenta reservar

**Entonces** se rechaza con "No se puede reservar en el pasado"

### CA-10 — Reservas simultáneas

**Dado que** dos clientes confirman a la vez el mismo bloque

**Cuando** ambas se procesan

**Entonces** solo una queda confirmada y la otra se rechaza

## Caso exitoso

Entrada (la cancha está libre y el cliente cumple las reglas; reserva 16:00 por 2 horas) → Validación de las reglas RN-05, RN-06, RN-07, RN-08, RN-09, RN-10, RN-12 → Procesamiento → Resultado: se crea una reserva confirmada con monto = precio por hora x 2.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Solape de horario | Rechazar | "Horario no disponible" | Reservas |
| Fuera de horario | Rechazar | Mensaje de horario | Reservas |
| Límite de 3 alcanzado | Rechazar | Mensaje de límite | Reservas del cliente |
| Cancha no activa o fecha pasada | Rechazar | Mensaje | Reservas |

## Integridad / no modificación

Si la reserva no puede realizarse: no se registra la reserva, no se marca ningún bloque como ocupado y no cambia el conteo de reservas del cliente.

## Criterios INVEST

- **Independiente:** solo requiere HU-02, HU-06, HU-08.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** asegurar mi horario de juego.
- **Estimable:** 8 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 10 escenarios BDD (5 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — Reservar una cancha libre y calcular el monto
- `features/reservas.feature` — Rechazar una reserva que se solapa con otra confirmada
- `features/reservas.feature` — Permitir una reserva contigua a otra existente
- `features/reservas.feature` — Rechazar reservas fuera del horario de la cancha
- `features/reservas.feature` — Rechazar una duración distinta de 1 o 2 horas
- `features/reservas.feature` — Rechazar una hora de inicio que no es exacta
- `features/reservas.feature` — Rechazar la cuarta reserva futura de un cliente
- `features/reservas.feature` — Rechazar una reserva en una cancha en mantenimiento
- `features/reservas.feature` — Rechazar una reserva en una fecha y hora que ya pasó
- `features/reservas.feature` — Dos clientes reservan a la vez el mismo horario

