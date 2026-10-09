# HU-004 — Actualizar Cancha

| Campo | Valor |
|---|---|
| ID | HU-004 |
| Título | Actualizar Cancha |
| Módulo | Gestión de canchas |
| Actor principal | Administrador |
| Prioridad | Pendiente de priorización |
| Estimación | 3 SP — edición más regla de inactivación con reservas futuras |
| Dependencias | HU-003 Registrar Cancha; HU-006 Reservar Cancha (para validar reservas futuras) |
| Estado | Pendiente |

## Historia
> **Como** administrador,
> **quiero** modificar los datos y el estado de una cancha,
> **para** mantener precios actualizados y retirar canchas en mantenimiento sin perder el historial.

## Análisis previo
- **Dato:** FR-004, BR-012, BR-013.
- **Inferencia:** cambiar el precio no altera el monto de reservas ya hechas (el monto se guarda en la reserva).
- **Pendiente:** aviso a clientes afectados al inactivar.

## Dependencias
- HU-003: la cancha debe existir.
- HU-006: se consultan reservas futuras para aplicar BR-012.

## Precondiciones
- Administrador con sesión; cancha existente.

## Reglas de negocio
### RN-01 — No eliminar
Las canchas no se borran; se inactivan (BR-013).
### RN-02 — Inactivación condicionada
No se puede inactivar si tiene reservas futuras confirmadas (BR-012).
### RN-03 — Nombre único y precio positivo
Mismas validaciones que HU-003.

## Descripción funcional
1. El administrador elige una cancha y edita nombre, deporte, precio o estado.
2. El sistema valida; si pasa a inactiva, revisa reservas futuras confirmadas.
3. Éxito: guarda cambios. Error: mensaje y sin cambios.
4. Se actualiza: registro de la cancha.

## Criterios de aceptación
### CA-01 — Edición exitosa
**Dado que** edita el precio a un valor válido
**Cuando** guarda
**Entonces** el listado muestra el nuevo precio.

### CA-02 — Inactivar sin reservas futuras
**Dado que** la cancha no tiene reservas futuras confirmadas
**Cuando** la pasa a inactiva
**Entonces** queda inactiva y deja de aparecer en disponibilidad.

### CA-03 — Inactivar con reservas futuras
**Dado que** la cancha tiene reservas futuras confirmadas
**Cuando** intenta inactivarla
**Entonces** se rechaza indicando que hay reservas pendientes y sigue activa.

### CA-04 — Nombre duplicado
**Dado que** el nuevo nombre pertenece a otra cancha
**Cuando** guarda
**Entonces** se rechaza.

### CA-05 — Historial intacto
**Dado que** la cancha cambia de precio
**Cuando** se consultan reservas anteriores
**Entonces** conservan su monto original.

## Caso exitoso
Entrada: Cancha 1, precio 120 → 140 → Validación OK → Se guarda → Nuevas reservas usan 140; las antiguas conservan 120.

## Casos de error
| Condición | Acción | Resultado | No debe modificarse |
|---|---|---|---|
| Inactivar con reservas futuras | Rechazar | Mensaje de reservas pendientes | Estado de la cancha |
| Nombre duplicado | Rechazar | Mensaje en nombre | Datos de la cancha |
| Precio inválido | Rechazar | Mensaje en precio | Datos de la cancha |

## Integridad
Si falla, la cancha conserva todos sus valores anteriores y no se alteran reservas.

## Gherkin
```gherkin
Feature: Actualizar cancha

  Scenario: Inactivar cancha sin reservas futuras
    Given una cancha activa sin reservas futuras
    When el administrador la marca como inactiva
    Then la cancha queda inactiva

  Scenario: Inactivar cancha con reservas futuras
    Given una cancha con una reserva futura confirmada
    When el administrador intenta inactivarla
    Then se rechaza y la cancha sigue activa
```
