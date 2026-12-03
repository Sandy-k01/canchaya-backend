# HU-05 — Actualizar Cancha

| Campo | Valor |
|---|---|
| ID | HU-05 |
| Título | Actualizar Cancha |
| Módulo | Gestión de canchas |
| Actor principal | Administrador |
| Requisitos que cubre | RF-04 |
| Prioridad (MoSCoW) | Must |
| Estimación | 3 puntos de historia — Edición más una regla que consulta reservas futuras. |
| Dependencias | HU-04, HU-09 |
| Estado | Pendiente |
| Origen | HU-004 (etapa 1, ajustada) |

## Historia

> **Como** administrador,
> **quiero** modificar los datos y el estado de una cancha,
> **para** mantener los precios al día y retirar canchas en mantenimiento sin perder el historial.

## Análisis previo

- **Dato:** cubre RF-04 y las reglas RN-04, RN-12, RN-13, RN-18 del PRD.
- **Inferencia:** Los clientes afectados no se notifican (fuera de alcance).
- **Pendiente de definición:** Aviso a clientes cuando se cancela por mantenimiento.

## Dependencias

- HU-04 Registrar Cancha
- HU-09 Reservar Cancha

## Precondiciones

- La cancha existe.
- El administrador tiene la sesión iniciada.

## Reglas de negocio

### RN-04 — Datos de la cancha
Cada cancha pertenece a un solo deporte, su nombre es único y su precio por hora es mayor que 0.

### RN-12 — Monto congelado
Monto = precio por hora x horas reservadas, y se guarda en la reserva; un cambio posterior de precio no lo altera.

### RN-13 — Canchas no se eliminan
Una cancha con reservas futuras confirmadas no puede pasar a mantenimiento o inactiva; las canchas no se borran, se inactivan.

### RN-18 — Auditoría
Se registra qué administrador crea o modifica canchas y horarios (created_by, updated_by) y quién cancela una reserva, con su motivo opcional (cancelada_por, motivo_cancelacion).

## Descripción funcional

El administrador edita nombre, superficie, capacidad, precio o estado de una cancha. Al pasarla a mantenimiento o inactiva, el sistema revisa que no tenga reservas futuras confirmadas. Un cambio de precio solo afecta las reservas nuevas.

## Criterios de aceptación

### CA-01 — Cambio de precio

**Dado que** el administrador cambia el precio por hora

**Cuando** guarda

**Entonces** las nuevas reservas usan el precio nuevo y las existentes conservan su monto; se registra al administrador como quien la modificó

### CA-02 — Mantenimiento sin reservas

**Dado que** la cancha no tiene reservas futuras confirmadas

**Cuando** la pasa a mantenimiento

**Entonces** deja de aparecer entre las canchas reservables

### CA-03 — Mantenimiento con reservas

**Dado que** la cancha tiene reservas futuras confirmadas

**Cuando** intenta pasarla a mantenimiento

**Entonces** se rechaza con el mensaje "La cancha tiene reservas futuras confirmadas" y sigue activa

### CA-04 — Nombre repetido

**Dado que** el nuevo nombre pertenece a otra cancha

**Cuando** guarda

**Entonces** se rechaza y conserva su nombre

## Caso exitoso

Entrada (el administrador cambia el precio por hora; guarda) → Validación de las reglas RN-04, RN-12, RN-13, RN-18 → Procesamiento → Resultado: las nuevas reservas usan el precio nuevo y las existentes conservan su monto; se registra al administrador como quien la modificó.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Cambio de estado con reservas futuras | Rechazar | Mensaje de reservas pendientes | Estado de la cancha |
| Nombre duplicado | Rechazar | Mensaje en nombre | Datos de la cancha |

## Integridad / no modificación

Si el cambio falla, la cancha conserva todos sus valores y no se modifican reservas.

## Criterios INVEST

- **Independiente:** solo requiere HU-04, HU-09.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** mantener los precios al día y retirar canchas en mantenimiento sin perder el historial.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 4 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/canchas.feature` — Cambiar el precio no altera el monto de las reservas existentes
- `features/canchas.feature` — Pasar a mantenimiento una cancha sin reservas futuras
- `features/canchas.feature` — Rechazar el mantenimiento de una cancha con reservas futuras
- `features/canchas.feature` — Rechazar renombrar una cancha con el nombre de otra

