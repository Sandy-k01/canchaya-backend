# HU-003 — Registrar Cancha

| Campo | Valor |
|---|---|
| ID | HU-003 |
| Título | Registrar Cancha |
| Módulo | Gestión de canchas |
| Actor principal | Administrador |
| Prioridad | Pendiente de priorización |
| Estimación | 3 SP — CRUD básico con validaciones |
| Dependencias | HU-002 Iniciar Sesión (acceso del administrador) |
| Estado | Pendiente |

## Historia
> **Como** administrador,
> **quiero** registrar canchas con su deporte y precio por hora,
> **para** que los clientes puedan reservarlas.

## Análisis previo
- **Dato:** FR-003; datos de la cancha: nombre, deporte, precio por hora, estado.
- **Inferencia:** estado inicial "activa".
- **Pendiente:** lista oficial de deportes (se usa texto libre / catálogo corto por definir).

## Dependencias
- HU-002: solo el administrador autenticado accede a esta función.

## Precondiciones
- Administrador con sesión iniciada.

## Reglas de negocio
### RN-01 — Nombre único
No se repiten nombres de cancha.
### RN-02 — Precio positivo
El precio por hora debe ser mayor que 0 (base de BR-010).
### RN-03 — Solo activas reservables
El estado inicial es "activa" (BR-006).

## Descripción funcional
1. El administrador abre "Nueva cancha".
2. Ingresa nombre, deporte, precio por hora y estado.
3. El sistema valida obligatorios, unicidad y precio.
4. Éxito: crea la cancha y la muestra en el listado.
5. Error: mensajes por campo, sin crear la cancha.
6. Se actualiza: tabla de canchas.

## Criterios de aceptación
### CA-01 — Registro exitoso
**Dado que** el administrador ingresa nombre nuevo, deporte y precio mayor a 0
**Cuando** guarda
**Entonces** la cancha aparece en el listado con estado activa.

### CA-02 — Nombre duplicado
**Dado que** ya existe "Cancha 1"
**Cuando** intenta registrar otra con ese nombre
**Entonces** se rechaza con mensaje y no se crea.

### CA-03 — Precio inválido
**Dado que** el precio es 0, negativo o no numérico
**Cuando** guarda
**Entonces** se rechaza con mensaje.

### CA-04 — Acceso restringido
**Dado que** un cliente tiene sesión
**Cuando** intenta abrir el registro de canchas
**Entonces** se le niega el acceso.

## Caso exitoso
Entrada: "Cancha Fútbol 7 A", fútbol, 120 Bs/h → Validación OK → Se crea → Aparece en el listado como activa.

## Casos de error
| Condición | Acción | Resultado | No debe modificarse |
|---|---|---|---|
| Nombre repetido | Rechazar | Mensaje en nombre | Tabla de canchas |
| Precio <= 0 | Rechazar | Mensaje en precio | Tabla de canchas |
| Usuario sin rol admin | Denegar | Acceso denegado | Tabla de canchas |

## Integridad
Ante cualquier error no se crea una cancha parcial.

## Gherkin
```gherkin
Feature: Registrar cancha

  Scenario: Registro exitoso
    Given un administrador con sesión iniciada
    When registra una cancha con nombre único y precio 120
    Then la cancha queda activa en el listado

  Scenario: Nombre duplicado
    Given existe la cancha "Cancha 1"
    When el administrador registra otra llamada "Cancha 1"
    Then se rechaza el registro
```
