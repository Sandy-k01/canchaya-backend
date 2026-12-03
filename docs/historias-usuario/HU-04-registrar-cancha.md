# HU-04 — Registrar Cancha

| Campo | Valor |
|---|---|
| ID | HU-04 |
| Título | Registrar Cancha |
| Módulo | Gestión de canchas |
| Actor principal | Administrador |
| Requisitos que cubre | RF-03 |
| Prioridad (MoSCoW) | Must |
| Estimación | 3 puntos de historia — CRUD básico con validaciones y catálogo de deportes. |
| Dependencias | HU-02 |
| Estado | Pendiente |
| Origen | HU-003 (etapa 1, ajustada) |

## Historia

> **Como** administrador,
> **quiero** registrar una cancha con su deporte, superficie, capacidad y precio por hora,
> **para** que los clientes puedan encontrarla y reservarla.

## Análisis previo

- **Dato:** cubre RF-03 y las reglas RN-04, RN-17, RN-18 del PRD.
- **Inferencia:** Los deportes del catálogo son Fútbol, Básquet y Tenis.
- **Pendiente de definición:** Alta de nuevos deportes desde la interfaz.

## Dependencias

- HU-02 Iniciar Sesión

## Precondiciones

- El administrador tiene la sesión iniciada.
- El deporte existe en el catálogo.

## Reglas de negocio

### RN-04 — Datos de la cancha
Cada cancha pertenece a un solo deporte, su nombre es único y su precio por hora es mayor que 0.

### RN-17 — Funciones del administrador
Solo el administrador gestiona canchas y horarios y ve las reservas de todos los clientes.

### RN-18 — Auditoría
Se registra qué administrador crea o modifica canchas y horarios (created_by, updated_by) y quién cancela una reserva, con su motivo opcional (cancelada_por, motivo_cancelacion).

## Descripción funcional

El administrador ingresa nombre, deporte (del catálogo), superficie, capacidad de jugadores y precio por hora. El sistema valida nombre único, deporte existente y precio mayor que 0, y crea la cancha en estado activa.

## Criterios de aceptación

### CA-01 — Registro exitoso

**Dado que** el administrador ingresa un nombre nuevo, un deporte existente y un precio mayor que 0

**Cuando** guarda

**Entonces** la cancha queda registrada con estado activa y aparece en el listado de su deporte; se registra al administrador como quien la creó

### CA-02 — Nombre repetido

**Dado que** ya existe una cancha con ese nombre

**Cuando** intenta registrar otra igual

**Entonces** se rechaza y el complejo conserva sus canchas

### CA-03 — Precio inválido

**Dado que** el precio es 0, negativo o no numérico

**Cuando** guarda

**Entonces** se rechaza con un mensaje claro

### CA-04 — Deporte inexistente

**Dado que** el deporte no está en el catálogo

**Cuando** guarda

**Entonces** se rechaza con el mensaje "El deporte seleccionado no existe"

### CA-05 — Acceso restringido

**Dado que** un cliente tiene la sesión iniciada

**Cuando** intenta abrir el registro de canchas

**Entonces** se le niega el acceso

## Caso exitoso

Entrada (el administrador ingresa un nombre nuevo, un deporte existente y un precio mayor que 0; guarda) → Validación de las reglas RN-04, RN-17, RN-18 → Procesamiento → Resultado: la cancha queda registrada con estado activa y aparece en el listado de su deporte; se registra al administrador como quien la creó.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Nombre repetido | Rechazar | Mensaje en nombre | Tabla canchas |
| Precio inválido | Rechazar | Mensaje en precio | Tabla canchas |
| Rol sin permiso | Denegar | Acceso denegado | Tabla canchas |

## Integridad / no modificación

Ante cualquier error no se crea una cancha parcial.

## Criterios INVEST

- **Independiente:** solo requiere HU-02.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** que los clientes puedan encontrarla y reservarla.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 5 escenarios BDD (1 con esquema y ejemplos).

## Escenarios BDD

- `features/canchas.feature` — Registrar una cancha nueva de un deporte existente
- `features/canchas.feature` — Rechazar una cancha con nombre repetido
- `features/canchas.feature` — Rechazar un precio por hora inválido
- `features/canchas.feature` — Rechazar una cancha de un deporte inexistente
- `features/canchas.feature` — Un cliente no puede registrar canchas

