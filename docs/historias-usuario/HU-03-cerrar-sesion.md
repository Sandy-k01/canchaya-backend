# HU-03 — Cerrar Sesión

| Campo | Valor |
|---|---|
| ID | HU-03 |
| Título | Cerrar Sesión |
| Módulo | Autenticación y usuarios |
| Actor principal | Usuario con sesión iniciada |
| Requisitos que cubre | RF-02 |
| Prioridad (MoSCoW) | Should |
| Estimación | 1 puntos de historia — Acción simple que invalida el token de sesión. |
| Dependencias | HU-02 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** usuario con sesión iniciada,
> **quiero** cerrar mi sesión,
> **para** proteger mi cuenta cuando uso un equipo compartido.

## Análisis previo

- **Dato:** cubre RF-02 y las reglas RN-14 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-02 Iniciar Sesión

## Precondiciones

- El usuario tiene la sesión iniciada.

## Reglas de negocio

### RN-14 — Reservas propias
Un cliente solo ve y cancela sus propias reservas.

## Descripción funcional

El usuario pulsa "Cerrar sesión". El sistema invalida su sesión y lo lleva a la pantalla de inicio de sesión. Desde ese momento las páginas protegidas le exigen iniciar sesión otra vez.

## Criterios de aceptación

### CA-01 — Cierre exitoso

**Dado que** el usuario tiene la sesión iniciada

**Cuando** pulsa "Cerrar sesión"

**Entonces** vuelve a la pantalla de inicio de sesión

### CA-02 — Páginas protegidas

**Dado que** el usuario cerró su sesión

**Cuando** intenta abrir "Mis reservas"

**Entonces** es redirigido al inicio de sesión

### CA-03 — Sesión invalidada

**Dado que** el usuario cerró su sesión

**Cuando** se usa su sesión anterior

**Entonces** el sistema la rechaza

## Caso exitoso

Entrada (el usuario tiene la sesión iniciada; pulsa "Cerrar sesión") → Validación de las reglas RN-14 → Procesamiento → Resultado: vuelve a la pantalla de inicio de sesión.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Sesión ya inválida | Redirigir al inicio de sesión | Pantalla de login | Datos de reservas |

## Integridad / no modificación

Cerrar sesión no modifica ningún dato de negocio.

## Criterios INVEST

- **Independiente:** solo requiere HU-02.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** proteger mi cuenta cuando uso un equipo compartido.
- **Estimable:** 1 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 1 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/autenticacion.feature` — Cerrar sesión impide el acceso a páginas protegidas

