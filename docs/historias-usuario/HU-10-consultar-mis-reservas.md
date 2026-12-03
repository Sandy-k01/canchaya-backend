# HU-10 — Consultar Mis Reservas

| Campo | Valor |
|---|---|
| ID | HU-10 |
| Título | Consultar Mis Reservas |
| Módulo | Reservas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-09 |
| Prioridad (MoSCoW) | Should |
| Estimación | 2 puntos de historia — Listado filtrado por usuario. |
| Dependencias | HU-02, HU-09 |
| Estado | Pendiente |
| Origen | HU-007 (etapa 1, ajustada) |

## Historia

> **Como** cliente,
> **quiero** ver mis reservas con su estado y monto,
> **para** recordar mis horarios y decidir si cancelo alguna.

## Análisis previo

- **Dato:** cubre RF-09 y las reglas RN-14 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-02 Iniciar Sesión
- HU-09 Reservar Cancha

## Precondiciones

- El cliente tiene la sesión iniciada.

## Reglas de negocio

### RN-14 — Reservas propias
Un cliente solo ve y cancela sus propias reservas.

## Descripción funcional

El cliente abre "Mis reservas" y ve cancha, fecha, horario, monto y estado de sus reservas, incluidas las canceladas. Nunca ve las de otros clientes.

## Criterios de aceptación

### CA-01 — Solo las propias

**Dado que** el cliente tiene reservas y otros también

**Cuando** abre "Mis reservas"

**Entonces** ve únicamente las suyas

### CA-02 — Sin reservas

**Dado que** el cliente no tiene reservas

**Cuando** abre "Mis reservas"

**Entonces** ve "Aún no tienes reservas"

### CA-03 — Canceladas visibles

**Dado que** el cliente canceló una reserva

**Cuando** abre "Mis reservas"

**Entonces** la ve con estado cancelada

## Caso exitoso

Entrada (el cliente tiene reservas y otros también; abre "Mis reservas") → Validación de las reglas RN-14 → Procesamiento → Resultado: ve únicamente las suyas.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Sin sesión | Redirigir al login | Pantalla de login | Reservas |
| Acceso a reserva ajena por URL | Denegar | Acceso denegado | Reservas |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-02, HU-09.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** recordar mis horarios y decidir si cancelo alguna.
- **Estimable:** 2 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 3 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — Un cliente ve solamente sus reservas
- `features/reservas.feature` — Un cliente sin reservas ve un mensaje
- `features/reservas.feature` — Las reservas canceladas se muestran con su estado

