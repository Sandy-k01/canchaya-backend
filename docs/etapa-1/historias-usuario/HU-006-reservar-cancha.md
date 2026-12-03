# HU-006 — Reservar Cancha

| Campo | Valor |
|---|---|
| ID | HU-006 |
| Título | Reservar Cancha |
| Módulo | Reservas |
| Actor principal | Cliente |
| Prioridad | Pendiente de priorización |
| Estimación | 8 SP — varias reglas de negocio, cálculo de monto y control de concurrencia |
| Dependencias | HU-002 Iniciar Sesión; HU-003 Registrar Cancha; HU-005 Consultar Disponibilidad |
| Estado | Pendiente |

## Historia
> **Como** cliente,
> **quiero** reservar una cancha en una fecha y hora libres,
> **para** asegurar mi horario de juego.

## Análisis previo
- **Dato:** FR-006, BR-003 a BR-008, BR-010.
- **Inferencia:** la reserva queda *confirmada* de inmediato; el pago es presencial.
- **Pendiente:** confirmación por correo/SMS.

## Dependencias
- HU-002: identifica al cliente.
- HU-003: debe existir la cancha.
- HU-005: el cliente elige un bloque libre desde la consulta.

## Precondiciones
- Cliente con sesión; cancha activa.

## Reglas de negocio
### RN-01 — Horario y duración
Inicio en hora exacta dentro de 08:00-22:00; duración de 1 o 2 horas y fin <= 22:00 (BR-003, BR-004).
### RN-02 — Sin solapes
No puede solaparse con otra reserva confirmada de la misma cancha y fecha (BR-005).
### RN-03 — Cancha activa
Solo canchas activas (BR-006).
### RN-04 — No pasado
Fecha y hora de inicio deben ser futuras (BR-007).
### RN-05 — Límite por cliente
Máximo 3 reservas confirmadas futuras por cliente (BR-008).
### RN-06 — Monto
Monto = precio por hora x horas (BR-010), guardado en la reserva.

## Descripción funcional
1. El cliente elige cancha, fecha, hora de inicio y duración.
2. El sistema valida RN-01 a RN-05.
3. Si todo es válido, en una sola transacción registra la reserva confirmada con el monto calculado.
4. Muestra confirmación con cancha, fecha, horario y monto.
5. Si falla alguna validación, muestra el motivo y no registra nada.
6. Se actualiza: tabla de reservas (un registro). Cancha y usuario no se modifican.

## Criterios de aceptación
### CA-01 — Reserva exitosa
**Dado que** la cancha está activa, el bloque libre y el cliente tiene menos de 3 reservas futuras
**Cuando** reserva 18:00 por 2 horas
**Entonces** se crea la reserva confirmada con monto = precio x 2.

### CA-02 — Horario ocupado
**Dado que** existe una reserva confirmada de 18:00 a 19:00
**Cuando** otro cliente reserva 18:00 a 20:00 en la misma cancha
**Entonces** se rechaza por solape y no se crea reserva.

### CA-03 — Límite de reservas
**Dado que** el cliente tiene 3 reservas confirmadas futuras
**Cuando** intenta una cuarta
**Entonces** se rechaza indicando el límite.

### CA-04 — Cancha inactiva
**Dado que** la cancha está inactiva
**Cuando** intenta reservarla
**Entonces** se rechaza.

### CA-05 — Fecha/hora pasada
**Dado que** la hora de inicio ya pasó
**Cuando** intenta reservar
**Entonces** se rechaza.

### CA-06 — Fuera de horario
**Dado que** la reserva terminaría después de las 22:00 o empieza antes de las 08:00
**Cuando** intenta reservar
**Entonces** se rechaza.

### CA-07 — Duración inválida
**Dado que** la duración no es 1 ni 2 horas
**Cuando** intenta reservar
**Entonces** se rechaza.

### CA-08 — Reserva simultánea
**Dado que** dos clientes envían a la vez el mismo bloque
**Cuando** ambas se procesan
**Entonces** solo una se confirma y la otra recibe el rechazo por horario ocupado.

## Caso exitoso
Entrada: Cancha 1 (120 Bs/h), mañana, 18:00, 2 h → Validación (activa, libre, futuro, <3 reservas) → Registro en transacción → Reserva confirmada por 240 Bs.

## Casos de error
| Condición | Acción | Resultado | No debe modificarse |
|---|---|---|---|
| Solape de horario | Rechazar | "Horario no disponible" | Reservas, canchas |
| Límite de 3 alcanzado | Rechazar | Mensaje de límite | Reservas del cliente |
| Cancha inactiva | Rechazar | Mensaje | Reservas |
| Fecha/hora pasada | Rechazar | Mensaje | Reservas |
| Fuera de horario / duración inválida | Rechazar | Mensaje | Reservas |

## Integridad
Si la reserva no puede realizarse:
- No se registra la reserva.
- No se marca ningún bloque como ocupado.
- No cambia el conteo de reservas del cliente.

## Gherkin
```gherkin
Feature: Reservar cancha

  Scenario: Reserva exitosa
    Given una cancha activa con el bloque 18:00-20:00 libre
    And un cliente con menos de 3 reservas futuras
    When reserva la cancha de 18:00 por 2 horas
    Then se crea una reserva confirmada con monto igual a precio por 2

  Scenario: Horario ocupado
    Given una reserva confirmada de 18:00 a 19:00
    When otro cliente reserva de 18:00 por 2 horas en la misma cancha
    Then se rechaza por solape
    And no se crea una nueva reserva

  Scenario: Límite de reservas
    Given un cliente con 3 reservas confirmadas futuras
    When intenta crear otra reserva
    Then se rechaza indicando el límite
```
