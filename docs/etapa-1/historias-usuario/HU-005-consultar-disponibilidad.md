# HU-005 — Consultar Disponibilidad

| Campo | Valor |
|---|---|
| ID | HU-005 |
| Título | Consultar Disponibilidad |
| Módulo | Reservas |
| Actor principal | Cliente |
| Prioridad | Pendiente de priorización |
| Estimación | 5 SP — cruza canchas activas con reservas por fecha y arma bloques horarios |
| Dependencias | HU-002 Iniciar Sesión; HU-003 Registrar Cancha |
| Estado | Pendiente |

## Historia
> **Como** cliente,
> **quiero** ver qué horarios están libres en cada cancha para una fecha,
> **para** elegir cuándo jugar sin consultar por teléfono.

## Análisis previo
- **Dato:** FR-005, BR-003, BR-005, BR-006.
- **Inferencia:** la consulta es de solo lectura y los bloques libres/ocupados son de 1 hora.
- **Pendiente:** filtro por deporte (opcional según PRD).

## Dependencias
- HU-002: acceso autenticado.
- HU-003: deben existir canchas.

## Precondiciones
- Cliente con sesión; al menos una cancha activa.

## Reglas de negocio
### RN-01 — Solo canchas activas
Se muestran únicamente canchas activas (BR-006).
### RN-02 — Horario de atención
Bloques entre 08:00 y 22:00 (BR-003).
### RN-03 — Ocupación
Un bloque está ocupado si una reserva confirmada lo cubre (BR-005); las canceladas liberan el bloque.

## Descripción funcional
1. El cliente elige una fecha (y opcionalmente deporte).
2. El sistema lista canchas activas con bloques libres y ocupados.
3. Si la fecha es pasada, informa y no ofrece bloques reservables.
4. No modifica datos.

## Criterios de aceptación
### CA-01 — Consulta exitosa
**Dado que** hay canchas activas y reservas ese día
**Cuando** el cliente consulta la fecha
**Entonces** ve cada cancha con sus bloques libres y ocupados.

### CA-02 — Reserva cancelada libera
**Dado que** una reserva del bloque 18:00 fue cancelada
**Cuando** consulta la fecha
**Entonces** el bloque 18:00 figura libre.

### CA-03 — Cancha inactiva oculta
**Dado que** una cancha está inactiva
**Cuando** consulta disponibilidad
**Entonces** no aparece.

### CA-04 — Fecha pasada
**Dado que** elige una fecha anterior a hoy
**Cuando** consulta
**Entonces** se informa que no se puede reservar en el pasado.

### CA-05 — Sin canchas
**Dado que** no hay canchas activas
**Cuando** consulta
**Entonces** se muestra "no hay canchas disponibles".

## Caso exitoso
Entrada: fecha de mañana → Validación de fecha OK → Cruce de canchas activas y reservas → Se muestra la grilla de bloques.

## Casos de error
| Condición | Acción | Resultado | No debe modificarse |
|---|---|---|---|
| Fecha pasada o inválida | Rechazar consulta | Mensaje | Reservas |
| Sin canchas activas | Informar | Mensaje vacío | Canchas |

## Integridad
Operación de solo lectura: no altera canchas ni reservas.

## Gherkin
```gherkin
Feature: Consultar disponibilidad

  Scenario: Ver bloques libres y ocupados
    Given la "Cancha 1" activa con una reserva a las 18:00 mañana
    When el cliente consulta la disponibilidad de mañana
    Then el bloque 18:00 aparece ocupado y los demás libres
```
