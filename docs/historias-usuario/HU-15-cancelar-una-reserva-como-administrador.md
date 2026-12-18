# HU-15 — Cancelar una Reserva como Administrador

| Campo | Valor |
|---|---|
| ID | HU-15 |
| Título | Cancelar una Reserva como Administrador |
| Módulo | Reservas |
| Actor principal | Administrador |
| Requisitos que cubre | RF-10 |
| Prioridad (MoSCoW) | Could |
| Estimación | 3 puntos de historia — Reutiliza la cancelación con distinto plazo y registro de quién cancela. |
| Dependencias | HU-09, HU-12 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** administrador,
> **quiero** cancelar la reserva de un cliente,
> **para** liberar el horario cuando la cancha no puede usarse.

## Análisis previo

- **Dato:** cubre RF-10 y las reglas RN-11, RN-17, RN-18 del PRD.
- **Inferencia:** Se avisa al cliente fuera del sistema.
- **Pendiente de definición:** Notificación automática al cliente.

## Dependencias

- HU-09 Reservar Cancha
- HU-12 Consultar Reservas del Día

## Precondiciones

- El administrador tiene la sesión iniciada.
- La reserva está confirmada y aún no ha comenzado.

## Reglas de negocio

### RN-11 — Plazo de cancelación
El cliente cancela hasta 2 horas antes del inicio (inclusive); el administrador, hasta el inicio de la reserva.

### RN-17 — Funciones del administrador
Solo el administrador gestiona canchas y horarios y ve las reservas de todos los clientes.

### RN-18 — Auditoría
Se registra qué administrador crea o modifica canchas y horarios (created_by, updated_by) y quién cancela una reserva, con su motivo obligatorio (cancelada_por, motivo_cancelacion).

## Descripción funcional

El administrador cancela una reserva confirmada que todavía no empezó, sin el plazo de 2 horas. El sistema la marca cancelada, registra al administrador como quien canceló y libera el horario.

## Criterios de aceptación

### CA-01 — Cancelación exitosa

**Dado que** la reserva está confirmada y no ha comenzado

**Cuando** el administrador la cancela indicando un motivo

**Entonces** queda cancelada con su motivo, se registra al administrador como quien canceló y el horario queda libre

### CA-02 — Reserva iniciada

**Dado que** la reserva ya comenzó

**Cuando** el administrador intenta cancelarla

**Entonces** se rechaza con "No se puede cancelar una reserva que ya comenzó"

## Caso exitoso

Entrada (la reserva está confirmada y no ha comenzado; el administrador la cancela indicando un motivo) → Validación de las reglas RN-11, RN-17, RN-18 → Procesamiento → Resultado: queda cancelada con su motivo, se registra al administrador como quien canceló y el horario queda libre.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Reserva ya iniciada | Rechazar | Mensaje | Estado de la reserva |
| Rol sin permiso | Denegar | Acceso denegado | Reserva |

## Integridad / no modificación

Si se rechaza, la reserva sigue confirmada.

## Criterios INVEST

- **Independiente:** solo requiere HU-09, HU-12.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** liberar el horario cuando la cancha no puede usarse.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 2 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — El administrador cancela una reserva próxima y queda registrado
- `features/reservas.feature` — El administrador no puede cancelar una reserva que ya comenzó

