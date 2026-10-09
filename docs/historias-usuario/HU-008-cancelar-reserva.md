# HU-008 — Cancelar Reserva

| Campo | Valor |
|---|---|
| ID | HU-008 |
| Título | Cancelar Reserva |
| Módulo | Reservas |
| Actor principal | Cliente |
| Prioridad | Pendiente de priorización |
| Estimación | 3 SP — validación de plazo y liberación de horario |
| Dependencias | HU-006 Reservar Cancha; HU-007 Consultar Mis Reservas |
| Estado | Pendiente |

## Historia
> **Como** cliente,
> **quiero** cancelar una reserva que ya no usaré,
> **para** liberar el horario y no ocupar un cupo de mi límite de reservas.

## Análisis previo
- **Dato:** FR-008, BR-009, BR-014, BR-008.
- **Inferencia:** la cancelación cambia el estado a "cancelada" (no borra el registro).
- **Pendiente:** política de reembolso (no hay pagos en el sistema).

## Dependencias
- HU-006: debe existir la reserva.
- HU-007: el cliente la selecciona desde su listado.

## Precondiciones
- Cliente con sesión; reserva propia en estado confirmada.

## Reglas de negocio
### RN-01 — Plazo
Solo hasta 2 horas antes del inicio (BR-009).
### RN-02 — Propiedad
Solo el dueño puede cancelar (BR-014).
### RN-03 — Conservar historial
La reserva pasa a "cancelada"; el horario queda libre y deja de contar para el límite de 3 (BR-008).

## Descripción funcional
1. El cliente elige "Cancelar" en una reserva confirmada.
2. El sistema valida propiedad, estado y plazo.
3. Éxito: estado = cancelada y confirma el mensaje.
4. Error: mensaje y la reserva sigue confirmada.
5. Se actualiza: el estado de esa reserva.

## Criterios de aceptación
### CA-01 — Cancelación exitosa
**Dado que** faltan más de 2 horas para el inicio
**Cuando** cancela
**Entonces** la reserva queda cancelada y el bloque aparece libre.

### CA-02 — Fuera de plazo
**Dado que** faltan 2 horas o menos
**Cuando** intenta cancelar
**Entonces** se rechaza y sigue confirmada.

### CA-03 — Reserva ajena
**Dado que** la reserva pertenece a otro cliente
**Cuando** intenta cancelarla
**Entonces** se deniega y no cambia.

### CA-04 — Ya cancelada
**Dado que** la reserva ya está cancelada
**Cuando** intenta cancelarla de nuevo
**Entonces** se informa y no hay cambios.

### CA-05 — Libera cupo
**Dado que** tenía 3 reservas futuras y cancela una
**Cuando** intenta reservar otra
**Entonces** el sistema lo permite.

## Caso exitoso
Entrada: reserva de mañana 18:00 cancelada hoy → Validación (dueño, confirmada, >2 h) → Estado = cancelada → Horario libre.

## Casos de error
| Condición | Acción | Resultado | No debe modificarse |
|---|---|---|---|
| Plazo vencido (<= 2 h) | Rechazar | Mensaje de plazo | Estado de la reserva |
| Reserva ajena | Denegar | 403/404 | Reserva |
| Ya cancelada | Informar | Mensaje | Reserva |

## Integridad
Si la cancelación falla la reserva sigue confirmada y el horario permanece ocupado.

## Gherkin
```gherkin
Feature: Cancelar reserva

  Scenario: Cancelación dentro del plazo
    Given una reserva confirmada que inicia en 5 horas
    When el cliente la cancela
    Then su estado es cancelada
    And el bloque queda libre

  Scenario: Cancelación fuera de plazo
    Given una reserva confirmada que inicia en 1 hora
    When el cliente intenta cancelarla
    Then se rechaza y sigue confirmada
```
