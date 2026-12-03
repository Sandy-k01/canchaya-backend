# HU-06 — Definir Horarios de una Cancha

| Campo | Valor |
|---|---|
| ID | HU-06 |
| Título | Definir Horarios de una Cancha |
| Módulo | Gestión de canchas |
| Actor principal | Administrador |
| Requisitos que cubre | RF-05 |
| Prioridad (MoSCoW) | Must |
| Estimación | 5 puntos de historia — Horario por día de la semana y regla de consistencia con reservas existentes. |
| Dependencias | HU-04 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** administrador,
> **quiero** definir el horario de atención de cada cancha para cada día de la semana,
> **para** que los clientes solo reserven cuando la cancha atiende.

## Análisis previo

- **Dato:** cubre RF-05 y las reglas RN-05, RN-15, RN-17, RN-18 del PRD.
- **Inferencia:** Un solo tramo horario por día (sin descansos intermedios).
- **Pendiente de definición:** Horarios excepcionales por feriados.

## Dependencias

- HU-04 Registrar Cancha

## Precondiciones

- La cancha existe.
- El administrador tiene la sesión iniciada.

## Reglas de negocio

### RN-05 — Horario por cancha y día
Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada.

### RN-15 — Consistencia de horarios
No se puede cambiar el horario de un día si deja reservas confirmadas futuras fuera del nuevo horario.

### RN-17 — Funciones del administrador
Solo el administrador gestiona canchas y horarios y ve las reservas de todos los clientes.

### RN-18 — Auditoría
Se registra qué administrador crea o modifica canchas y horarios (created_by, updated_by) y quién cancela una reserva, con su motivo opcional (cancelada_por, motivo_cancelacion).

## Descripción funcional

Para cada cancha y día, el administrador fija hora de apertura y de cierre (horas exactas, cierre posterior a apertura) o deja el día sin horario para cerrar la cancha. Si el cambio dejara reservas confirmadas fuera del nuevo horario, se rechaza.

## Criterios de aceptación

### CA-01 — Definir horario

**Dado que** el administrador define un día con apertura y cierre válidos

**Cuando** guarda

**Entonces** el horario de ese día queda registrado y se registra al administrador como quien lo definió

### CA-02 — Cierre inválido

**Dado que** el cierre es igual o anterior a la apertura

**Cuando** guarda

**Entonces** se rechaza con el mensaje "La hora de cierre debe ser posterior a la de apertura"

### CA-03 — Horas no exactas

**Dado que** una hora tiene minutos distintos de cero

**Cuando** guarda

**Entonces** se rechaza con el mensaje "Las horas deben ser exactas"

### CA-04 — Cerrar un día

**Dado que** la cancha no tiene reservas confirmadas futuras ese día

**Cuando** elimina el horario del día

**Entonces** la cancha figura como cerrada ese día

### CA-05 — Reservas fuera del nuevo horario

**Dado que** hay reservas confirmadas que quedarían fuera

**Cuando** cambia el horario

**Entonces** se rechaza y el horario anterior se conserva

## Caso exitoso

Entrada (el administrador define un día con apertura y cierre válidos; guarda) → Validación de las reglas RN-05, RN-15, RN-17, RN-18 → Procesamiento → Resultado: el horario de ese día queda registrado y se registra al administrador como quien lo definió.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Cierre <= apertura | Rechazar | Mensaje en cierre | Tabla horarios_cancha |
| Reservas fuera del nuevo horario | Rechazar | Mensaje de reservas afectadas | Horario anterior |

## Integridad / no modificación

Si el cambio se rechaza, el horario anterior permanece intacto.

## Criterios INVEST

- **Independiente:** solo requiere HU-04.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** que los clientes solo reserven cuando la cancha atiende.
- **Estimable:** 5 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 5 escenarios BDD (2 con esquema y ejemplos).

## Escenarios BDD

- `features/canchas.feature` — Definir el horario de atención de una cancha por día
- `features/canchas.feature` — Rechazar un horario donde el cierre no es posterior a la apertura
- `features/canchas.feature` — Rechazar horas que no son exactas
- `features/canchas.feature` — Cerrar una cancha un día de la semana
- `features/canchas.feature` — Rechazar un horario que deja reservas confirmadas fuera

