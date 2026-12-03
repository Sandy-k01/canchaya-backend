# HU-007 — Consultar Mis Reservas

| Campo | Valor |
|---|---|
| ID | HU-007 |
| Título | Consultar Mis Reservas |
| Módulo | Reservas |
| Actor principal | Cliente |
| Prioridad | Pendiente de priorización |
| Estimación | 2 SP — listado filtrado por usuario |
| Dependencias | HU-002 Iniciar Sesión; HU-006 Reservar Cancha |
| Estado | Pendiente |

## Historia
> **Como** cliente,
> **quiero** ver mis reservas con su estado y monto,
> **para** recordar mis horarios y decidir si cancelo alguna.

## Análisis previo
- **Dato:** FR-007, BR-014.
- **Inferencia:** el orden por defecto es por fecha ascendente.
- **Pendiente:** paginación (según volumen).

## Dependencias
- HU-002: identifica al cliente.
- HU-006: genera las reservas a listar.

## Precondiciones
- Cliente con sesión.

## Reglas de negocio
### RN-01 — Solo las propias
El cliente solo ve sus reservas (BR-014).
### RN-02 — Historial conservado
Las canceladas se muestran con estado "cancelada".

## Descripción funcional
1. El cliente abre "Mis reservas".
2. El sistema lista cancha, fecha, horario, monto y estado.
3. Si no hay reservas, muestra mensaje vacío.
4. Solo lectura.

## Criterios de aceptación
### CA-01 — Listado propio
**Dado que** el cliente tiene reservas
**Cuando** abre "Mis reservas"
**Entonces** ve únicamente sus reservas con cancha, fecha, horario, monto y estado.

### CA-02 — Aislamiento
**Dado que** otro cliente tiene reservas
**Cuando** el primero consulta su lista
**Entonces** no aparecen reservas ajenas.

### CA-03 — Sin reservas
**Dado que** no tiene reservas
**Cuando** abre la pantalla
**Entonces** ve "aún no tienes reservas".

### CA-04 — Canceladas visibles
**Dado que** canceló una reserva
**Cuando** consulta
**Entonces** aparece con estado cancelada.

## Caso exitoso
Entrada: cliente con 2 reservas → Identificación por sesión → Consulta filtrada por su id → Lista de 2 reservas.

## Casos de error
| Condición | Acción | Resultado | No debe modificarse |
|---|---|---|---|
| Sin sesión | Redirigir al login | Pantalla de login | Reservas |
| Intento de ver reserva ajena por URL | Denegar | Acceso denegado (403/404) | Reservas |

## Integridad
Operación de solo lectura.

## Gherkin
```gherkin
Feature: Consultar mis reservas

  Scenario: Ver solo mis reservas
    Given Ana tiene 2 reservas y Luis tiene 1
    When Ana abre "Mis reservas"
    Then ve 2 reservas y ninguna de Luis
```
