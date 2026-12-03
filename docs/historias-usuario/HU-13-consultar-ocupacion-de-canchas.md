# HU-13 — Consultar Ocupación de Canchas

| Campo | Valor |
|---|---|
| ID | HU-13 |
| Título | Consultar Ocupación de Canchas |
| Módulo | Reportes |
| Actor principal | Administrador |
| Requisitos que cubre | RF-12 |
| Prioridad (MoSCoW) | Could |
| Estimación | 5 puntos de historia — Agregaciones por cancha y por deporte sobre horarios y reservas. |
| Dependencias | HU-06, HU-09 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** administrador,
> **quiero** ver el porcentaje de ocupación por cancha y por deporte en un rango de fechas,
> **para** decidir horarios, precios y mantenimiento con datos.

## Análisis previo

- **Dato:** cubre RF-12 y las reglas RN-05, RN-07 del PRD.
- **Inferencia:** Se cuentan solo horas dentro del horario de atención.
- **Pendiente de definición:** Exportar el reporte.

## Dependencias

- HU-06 Definir Horarios de una Cancha
- HU-09 Reservar Cancha

## Precondiciones

- El administrador tiene la sesión iniciada.

## Reglas de negocio

### RN-05 — Horario por cancha y día
Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada.

### RN-07 — Sin solapes
No pueden existir dos reservas confirmadas que se solapen en la misma cancha y fecha. Las canceladas liberan el horario.

## Descripción funcional

El administrador elige una cancha o un deporte y un rango de fechas. El sistema calcula las horas disponibles según los horarios, las horas reservadas (solo reservas confirmadas) y el porcentaje de ocupación.

## Criterios de aceptación

### CA-01 — Ocupación de una cancha

**Dado que** hay reservas confirmadas en el rango

**Cuando** consulta Fútbol 1 del 03 al 05 de diciembre

**Entonces** ve 33 horas disponibles, 5 reservadas y 15,2 % de ocupación

### CA-02 — Ocupación de un deporte

**Dado que** hay reservas de varias canchas

**Cuando** consulta Tenis del 04 al 06 de diciembre

**Entonces** ve 72 horas disponibles, 4 reservadas y 5,6 % de ocupación

### CA-03 — Reservas canceladas

**Dado que** la única reserva del día está cancelada

**Cuando** consulta esa cancha ese día

**Entonces** ve 0 horas reservadas y 0,0 % de ocupación

### CA-04 — Rango inválido

**Dado que** la fecha final es anterior a la inicial

**Cuando** consulta

**Entonces** se rechaza con un mensaje claro

## Caso exitoso

Entrada (hay reservas confirmadas en el rango; consulta Fútbol 1 del 03 al 05 de diciembre) → Validación de las reglas RN-05, RN-07 → Procesamiento → Resultado: ve 33 horas disponibles, 5 reservadas y 15,2 % de ocupación.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Rango inválido | Rechazar | Mensaje | Datos |
| Rol sin permiso | Denegar | Acceso denegado | Datos |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-06, HU-09.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** decidir horarios, precios y mantenimiento con datos.
- **Estimable:** 5 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 4 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/reportes.feature` — Ocupación de una cancha en un rango de fechas
- `features/reportes.feature` — Ocupación de un deporte completo en un rango de fechas
- `features/reportes.feature` — Las reservas canceladas no cuentan como ocupación
- `features/reportes.feature` — Rechazar un rango de fechas inválido

